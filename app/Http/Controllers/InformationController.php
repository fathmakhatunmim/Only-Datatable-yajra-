<?php



namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Information;
use Yajra\DataTables\Facades\DataTables;


class InformationController extends Controller
{
  public function index(Request $request)
{
    
    $data = Information::select(['id', 'name', 'age']);

    if ($request->ajax()) {
    return DataTables::of($data)
        ->addIndexColumn()
        ->addColumn('action', function($row){
            return '<a href="javascript:void(0)" class="btn btn-info btn-sm editButton" data-id="'.$row->id.'">Edit</a>
                    <a href="javascript:void(0)" class="btn btn-danger btn-sm deleteButton" data-id="'.$row->id.'">Delete</a>';
        })
        ->rawColumns(['action'])
        ->make(true);
}


    return view('information.index'); // Blade view
}



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
