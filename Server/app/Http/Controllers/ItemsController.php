<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Request;
use App\Models\Items;
use App\Http\Requests\StoreItems;
use App\Http\Requests\UpdateItems;

class ItemsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Items::with('department');
        $filters = [
            'name' => fn($value) => $query->where('name', 'like', '%' . $value . '%'),
            'department_id' => fn($value) => $query->where('department_id', $value),
            'status' => fn($value) => $query->where('status', $value),
            'description' => fn($value) => $query->where('description', 'like', '%' . $value . '%'),
            'orderBy' => fn($value) => $query->orderBy($value)
        ];

        foreach ($filters as $param => $action) {
            if ($request->filled($param)) {
                $action($request->input($param));
            }
        }

        $perPage = $request->integer('limit', 15); 

        return response()->json($query->paginate($perPage), Response::HTTP_OK);
    }
        
    public function store(StoreItems $request): JsonResponse
    {
        $data = $request->all();
        $result = Items::create($data);
        return response()->json($result, Response::HTTP_CREATED);
    }

    public function show(int $id): JsonResponse
    {
        $item = Items::with('departments')->find($id);

        if(!$item){
            return response()->json(
                [
                    "Error" => "item",
                    "Message" => "item not found"
                ],
                Response::HTTP_NOT_FOUND
            );
        }

        return response()->json($item, Response::HTTP_OK);

    }

    public function update(UpdateItems $request, int $id): JsonResponse
    {
        $item = Items::find($id);

        if(!$item)
        {
            return response()->json([
                "Error" => "Item update",
                "Message" => "Item not found"
            ], Response::HTTP_NOT_FOUND);
        }

        $data = $request->all();
        $item->update($data);
        return response()->json([
            "Message" => "item updated success"
        ], Response::HTTP_OK);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = Items::find($id);

        if(!$item)
        {
            return response()->json(
                [
                    "Error" => "item update",
                    "Message" => "item not found"
                ],
                Response::HTTP_NOT_FOUND
            );
        }

        $item->delete();
        return response()->json(
            [
                "Message" => "item deleted success"
            ],
            Response::HTTP_OK
        );
    }

}
