<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Category;
use App\Models\Task;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;



class TaskController extends Controller
{
    public function gettaskall()
    {
        $task=Task::all();
        return response()->json($task,200);

    }

    public function index()
    {
        $tasks=Auth::user()->tasks;
        return response()->json($tasks,200);
    }
    public function show(int $id)
    {
        try
        {
           $user_id=Auth::user()->id;
           $task=Task::findOrFail($id);
           if($task->user_id != $user_id)
           return response()->json(['message'=>'noting unvalidaert'],404);

           return response()->json($task,200);
        }
        catch(Exception $e)
        {
            return response()->json([
                'error'=>'something updateing unvalidaert',
                 'drtlais'=>$e->getMessage()
            ]);
        }
     
        
    }
    public function store(StoreTaskRequest $request)
    {
        $user_id=Auth::user()->id;
        $validateData=$request->validated();
        $validateData['user_id']=$user_id;
        $task=Task::create($validateData);
        return response()->json($task ,201);
        
    }
    public function update(UpdateTaskRequest $request ,int $id)
    {
        try
        {
        $user_id=Auth::user()->id;
        $task=Task::findOrFail($id);
        if($task->user_id != $user_id)
           return response()->json(['message'=>'unvalidaert']);

        $task->update($request->all());
        return response()->json($task ,200);
        }
        catch(Exception $e)
        {
            return response()->json([
                'error'=>'something updateing unvalidaert',
                 'drtlais'=>$e->getMessage()
            ]);
        }
    }
    public function destroy(int $id)
    {
        try
        {
        $user_id=Auth::user()->id;
        $task=Task::findOrFail($id);
        if($task->user_id != $user_id)
            return response()->json(['message'=>'on delete unvalidaert']);
        $task->delete();
        return response()->json(null ,204);
        }
        catch(Exception $e)
        {
            return response()->json([
                'error'=>'something delete unvalidaert',
                 'drtlais'=>$e->getMessage()
            ]);
        }
    }
    public function getUser(int $id)
    {
        $user=Task::findOrFail($id)->user;
        return response()->json($user,200);

    }
    public function addcategoriesTask(Request $request,int $id)
    {
        $task=Task::findOrFail($id);
        $task->categories()->attach($request->category_id);
        return response()->json('res caregories',201);
    }
    public function getCategories(int $id)
    {
        $categories=Task::findOrFail($id)->categories;
        return response()->json($categories,200);
    }
    public function getCategoriesTask(int $id)
    {
        $tasks=Category::findOrFail($id)->tasks;
        return response()->json($tasks,200);
    }
    
    public function gettaskordered(Request $request)
    {
        
            $order = $request->input('order', 'desc');
            $priorityOrder = $order === 'asc' ? "FIELD(priority, 'low', 'medium', 'high')" : "FIELD(priority, 'high', 'medium', 'low')";
            $tasks = Auth::user()->tasks()->orderByRaw($priorityOrder)->get();
            return response()->json($tasks, 200);
      
           
        
    }

    public function addfavoriteTotask(int $id)
    {
        Task::findorFail($id);
        Auth::user()->favoriteTask()->syncWithoutDetaching($id);
        return response()->json([
            'message'=>'yes create favorites'
        ]);
    }
    public function removefavorites(int $id)
    {
        Task::findOrFail($id);
        Auth::user()->favoriteTask()->detach($id);
         return response()->json([
            'message'=>'yes remove from favorites'
        ]);
    }
    public function getFavoriteTasks()
    {
        $favoriteTask=Auth::user()->favoriteTask;
        return response()->json($favoriteTask,200);
    }

}
