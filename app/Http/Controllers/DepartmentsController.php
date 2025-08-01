<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Departments;
use App\Http\Requests\StoreDepartments;
use App\Http\Requests\UpdateDepartments;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\UpdateStatusDepartmentRequest;


class DepartmentsController extends Controller
{
    public function index(Request $request): JsonResponse
    {

        $query = Departments::withCount('items');

        $filters = [
            'name' => fn($value) => $query->where('name', 'like', '%' . $value . '%'),
            'status' => fn($value) => $query->where('status', $value),
            'orderBy' => fn($value) => $query->orderBy($value)
        ];

        foreach ($filters as $param => $action) {
            if ($request->filled($param)) {
                $action($request->input($param));
            }
        }

        return response()->json($query->paginate(),Response::HTTP_OK);
    }

    public function store(StoreDepartments $request): JsonResponse
    {
        $data = $request->all();
        $result = Departments::create($data);
        return response()->json([
            "Result" => $result,
            "Request" => $request
        ], Response::HTTP_CREATED);
    }

    public function show(int $id): JsonResponse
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

    public function update(UpdateDepartments $request, int $id): JsonResponse
    {
        $department = Departments::find($id);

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

    public function destroy(int $id): JsonResponse
    {

        $department = Departments::find($id);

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

        if ($department->items()->exists()) 
        {
            return response()->json(
                ["message" => "Not delete, department with item associated"],
                Response::HTTP_CONFLICT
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

    public function updateStatus(UpdateStatusDepartmentRequest $request, int $id): JsonResponse
    {
        $validated = $request->validated();

        $department = Departments::find($id);

        if (!$department) {
            return response()->json(["message" => "Department not found."], Response::HTTP_NOT_FOUND);
        }

        $newStatus = $validated['status'];

        DB::transaction(function () use ($department, $newStatus) {
            $department->update(['status' => $newStatus]);
            $department->items()->update(['status' => $newStatus]);
        });


        $action = $newStatus === 'active' ? 'active' : 'inactive';

        return response()->json([
            'message' => "Departmens {$action} and other associated items"
        ], Response::HTTP_OK);
    }
    
}
