<?php

namespace App\Http\Controllers;

use App\Models\Cateprocedure;
use App\Models\Procedure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProcedureController extends Controller
{

    public function index(Cateprocedure $cateprocedure)
    {
        $procedures = Procedure::where('cateprocedure_id', $cateprocedure->id)
            ->select('users.name as user_name', 'procedures.assign_id', 'procedures.id', 'procedures.title', 'procedures.job', 'procedures.active')
            ->leftjoin('users', 'procedures.assign_id', '=', 'users.id')
            ->get();

        return view('admin.procedure.index', compact('cateprocedure', 'procedures'));
    }

    public function userCreate(Procedure $procedure)
    {
    }


    /**
     * Display the specified resource.
     */
    public function show(Procedure $procedure)
    {
        return view('admin.procedure.show', compact('procedure'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function toggle(Procedure $procedure)
    {
        if ($procedure->active == 0) {
            $procedure->active = 1;

            $procedure->save();
        } else {
            $procedure->active = 0;

            $procedure->save();
        }

        return redirect()->route('admin.procedure.index',$procedure->cateprocedure_id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Procedure $procedure)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Procedure $procedure)
    {
        //
    }
}
