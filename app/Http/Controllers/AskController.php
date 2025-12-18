<?php

namespace App\Http\Controllers;

use App\Models\Ask;
use App\Models\Procedure;
use App\Models\Stage;
use App\Models\StageComment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AskController extends Controller
{


    public function index()
    {

        $loggedUser = auth()->user();

        $permissionIds = DB::table('ask_user_permissions')->where('user_id', $loggedUser->id)->pluck('ask_id');

        $asks = Ask::select('asks.id', 'asks.title', 'asks.status', 'masjeds.name', 'masjeds.haser_number')
            ->join('masjeds', 'asks.masjed_id', '=', 'masjeds.id')
            ->whereIn('asks.id', $permissionIds)
            ->where('asks.status', 'going')
            ->get();

        return view('ask.index', compact('asks'));
    }

    public function show(Ask $ask)
    {
        $loggedUser = auth()->user(); //asker

        $ask = Ask::where('asks.id', $ask->id)
            ->select('asks.id', 'asks.title', 'masjeds.name as masjed_name', 'asks.status', 'users.name as user_name')
            ->join('masjeds', 'asks.masjed_id', '=', 'masjeds.id')
            ->join('users', 'asks.asker_id', '=', 'users.id')
            ->first();

        $currentStage = Stage::where(['ask_id' => $ask->id, 'status' => 'going'])->first();

        //seen at
        $ask_user_permission = DB::table('ask_user_permissions')
            ->where([
                'stage_id' => $currentStage->id,
            ])
            ->first();

        if (!$ask_user_permission) {
            return back();
        }

        if ($ask_user_permission->seen_at == NULL) {
            DB::table('ask_user_permissions')
                ->where([
                    'stage_id' => $currentStage->id,
                    'user_id' => $loggedUser->id,
                ])
                ->update([
                    'seen_at' => date('Y-m-d H:i:s')
                ]);
        }

        //show steps
        $stages = Stage::where('stages.ask_id', $ask->id)
            ->select('users.name as user_name', 'stages.id', 'procedure_title', 'status', 'stages.job', 'assign_id', 'ask_user_permissions.seen_at', 'ask_user_permissions.done_at')
            ->leftjoin('users', 'stages.assign_id', '=', 'users.id')
            ->leftjoin('ask_user_permissions', 'stages.id', '=', 'ask_user_permissions.stage_id')
            ->get();

        $comments = StageComment::where('stage_id', $currentStage->id)
            ->select('stage_comments.content', 'users.name')
            ->join('users', 'stage_comments.by_id', '=', 'users.id')
            ->get();

        $prevStages = Stage::where('ask_id', $ask->id)
            ->where('id', '<', $currentStage->id)
            ->where('job', '<>', 'ask')
            ->get();

        $moderators = User::all();

        // return $stage;

        return view('ask.show', compact('ask', 'loggedUser', 'stages', 'prevStages', 'currentStage', 'moderators', 'comments'));
    }

    public function selectModerator(Request $request)
    {
        $loggedUser = auth()->user();

        $currentStage = Stage::where(['ask_id' => $request->ask_id, 'status' => 'going'])->first();

        $nextStage = Stage::where(['id' => $currentStage->id + 1])->first();

        $currentStage->update([
            'status' => 'replied'
        ]);

        $nextStage->update([
            'status' => 'going',
            'assign_id' => $request->moderator_id
        ]);

        //give next user a permission
        DB::table('ask_user_permissions')
            ->insert([
                'ask_id' => $request->ask_id,
                'stage_id' => $nextStage->id,
                'user_id' => $request->moderator_id,
            ]);

        if ($request->comment) {
            StageComment::create([
                'content' => $request->comment,
                'stage_id' => $currentStage->id,
                'by_id' => $loggedUser->id
            ]);
        }

        DB::table('ask_user_permissions')
            ->where([
                'stage_id' => $currentStage->id,
            ])
            ->update([
                'done_at' => date('Y-m-d H:i:s')
            ]);

        return back();
    }

    public function moderatorVisit(Request $request)
    {
        $loggedUser = auth()->user();

        $currentStage = Stage::where(['ask_id' => $request->ask_id, 'status' => 'going'])->first();

        $nextStage = Stage::where(['id' => $currentStage->id + 1])->first();

        if ($request->comment) {
            StageComment::create([
                'content' => $request->comment,
                'stage_id' => $currentStage->id,
                'by_id' => $loggedUser->id
            ]);
        }

        // make current stage as done
        DB::table('ask_user_permissions')
            ->where([
                'stage_id' => $currentStage->id,
            ])
            ->update([
                'done_at' => date('Y-m-d H:i:s')
            ]);

        $currentStage->update([
            'status' => 'replied'
        ]);

        $nextStage->update([
            'status' => 'going'
        ]);

        DB::table('ask_user_permissions')
            ->insert([
                'ask_id' => $nextStage->ask_id,
                'stage_id' => $nextStage->id,
                'user_id' => $nextStage->assign_id,
            ]);

        return back();
    }

    public function decision(Request $request)
    {
        // return $request->all();
        $loggedUser = auth()->user();

        if ($request->decision == 'return') {

            $setCurrentStage = Stage::find($request->prev_stage_id);

            Stage::where('ask_id', $setCurrentStage->ask_id)
                ->where('id', '>', $setCurrentStage->id)
                ->update(['status' => NULL]);

            $setCurrentStage->status = 'going';

            $setCurrentStage->save();

            $ask_user_permission = DB::table('ask_user_permissions')
                ->where('stage_id', $setCurrentStage->id)
                ->first();

            DB::table('ask_user_permissions')
                ->where('id', $ask_user_permission->id)
                ->update([
                    'seen_at' => NULL,
                    'done_at' => NULL,
                ]);

            DB::table('ask_user_permissions')
                ->where('ask_id', $ask_user_permission->ask_id)
                ->where('id', '>', $ask_user_permission->id)
                ->delete();
        }

        if ($request->decision == 'agree') {

            // return $request->all();

            $currentStage = Stage::where(['ask_id' => $request->ask_id, 'status' => 'going'])->first();

            $nextStage = Stage::where(['id' => $currentStage->id + 1])->first();

            //add comment if exsit
            if ($request->comment) {
                StageComment::create([
                    'content' => $request->comment,
                    'stage_id' => $currentStage->id,
                    'by_id' => $loggedUser->id
                ]);
            }

            //update current stage
            $currentStage->update([
                'status' => 'replied'
            ]);

            //update next stage
            $nextStage->update([
                'status' => 'going'
            ]);


            //give next user a permission
            DB::table('ask_user_permissions')
                ->insert([
                    'ask_id' => $nextStage->ask_id,
                    'stage_id' => $nextStage->id,
                    'user_id' => $nextStage->assign_id,
                ]);

            //make this stage is done
            DB::table('ask_user_permissions')
                ->where([
                    'stage_id' => $currentStage->id,
                ])
                ->update([
                    'done_at' => date('Y-m-d H:i:s')
                ]);
        }

        if ($request->decision == 'rejected') {

            Ask::where('id', $request->ask_id)
                ->update([
                    'status' => 'rejected'
                ]);

            $currentStage = Stage::where(['ask_id' => $request->ask_id, 'status' => 'going'])->first();

            DB::table('ask_user_permissions')
                ->where([
                    'ask_id' => $request->ask_id,
                    'stage_id' => $currentStage->id,
                    'user_id' => $currentStage->assign_id
                ])->update([
                    'rejected_at' => date('Y-m-d H:i:s')
                ]);
        }

        return redirect()->route('ask.index');
    }

    public function create()
    {
        return view('ask.create');
    }

    public function store(Request $request)
    {
        $loggedUser = auth()->user();

        $procedures = Procedure::where('cateprocedure_id', $request->cateprocedure_id)
            ->where('active', 1)
            ->get();

        // return $procedures;

        $ask = Ask::create([
            'title' => $request->title,
            'asker_id' => $loggedUser->id,
            'masjed_id' => 1,
            'cateprocedure_id' => $request->cateprocedure_id,
            'status' => 'going'
        ]);

        foreach ($procedures as $key => $procedure) {

            if ($key == 0) {

                //this is first stage
                $stage = Stage::create([
                    'ask_id' => $ask->id,
                    'procedure_title' => $procedure->title,
                    'job' => $procedure->job,
                    'assign_id' => $loggedUser->id,
                    'status' => 'waiting'
                ]);

                DB::table('ask_user_permissions')->insert([
                    'ask_id' => $ask->id,
                    'stage_id' => $stage->id,
                    'user_id' => $loggedUser->id,
                    'seen_at' => date('Y-m-d H:i:s')
                ]);
            }

            if ($key == 1) {

                $stage = Stage::create([
                    'ask_id' => $ask->id,
                    'procedure_title' => $procedure->title,
                    'job' => $procedure->job,
                    'assign_id' => $procedure->assign_id,
                    'status' => 'going'
                ]);

                DB::table('ask_user_permissions')->insert([
                    'ask_id' => $ask->id,
                    'stage_id' => $stage->id,
                    'user_id' => $procedure->assign_id
                ]);
            }

            if ($key > 1) {

                $stage = Stage::create([
                    'ask_id' => $ask->id,
                    'procedure_title' => $procedure->title,
                    'job' => $procedure->job,
                    'assign_id' => $procedure->assign_id,
                    'status' => NULL
                ]);
            }
        }

        return redirect()->route('ask.index');
    }
}
