<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Request;
use App\Models\Departments;
use App\Http\Requests\StoreDepartments;
use App\Http\Requests\UpdateDepartments;



class DepartmentsController extends Controller
{
    public function index(Request $request)
    {
        $query = Departments::query();

        if ($request->has('name')) {
            $query->where('name', 'like', '%' . $request->query('name') . '%');
        }

        return response()->json($query->paginate(),Response::HTTP_OK);
    }

    public function store(StoreDepartments $request)
    {
        $data = $request->all();
        $result = Departments::create($data);
        return response()->json([
            "Result" => $result,
            "Request" => $request
        ], Response::HTTP_CREATED);
    }

    public function show($id)
    {
        $department = Departments::where('id', $id)->first();

        if(!$department)
        {
            return response()->json(
                [
                    "Error" => "",
                    "Message" => "Departments not found"
                ],
                Response::HTTP_NOT_FOUND
            );
        }

        return response()->json($department, Response::HTTP_OK);
    }

    public function update(UpdateDepartments $request, $id)
    {
        $department = Departments::findOrFail($id);

        if(!$department)
        {
            return response()->json(
                [
                    "Error" => "Department update",
                    "Message" => "Department not found"
                ],
                Response::HTTP_NOT_FOUND
            );
        }

        $data = $request->all();

        $department->update($data);

        return response()->json(
            [
                "Message" => "Department updated success"
            ],
            Response::HTTP_OK
        );
    }

    public function destroy($id)
    {

        $department = Departments::findOrFail($id);

        if(!$department)
        {
            return response()->json(
                [
                    "Error" => "Department delete",
                    "Message" => "Department not found"
                ],
                Response::HTTP_NOT_FOUND
            );
        }

        $department->delete();
        return response()->json(
            [
                "Message" => "Department deleted success"
            ],
            Response::HTTP_OK
        );
    }
    
}
