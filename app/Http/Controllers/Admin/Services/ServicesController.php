<?php

namespace App\Http\Controllers\Admin\Services;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;

class ServicesController extends Controller
{

    public function index()
    {
        $services = Service::all();
        return view('auth-user.admin.services.index', compact('services'));
    }


    public function create()
    {
        return view('auth-user.admin.services.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'required|image',
            'url' => 'required',
            'scope'=>'nullable'

        ]);

        $image = $request->file('image')->store('services', 'public');


        // dd([
        //     'title' => $request->title,
        //     'description' => $request->description,
        //     'image' => $image,
        //     'url' => $request->url,
        //     'scope'=>$request->scope,
        //     'lists' => json_encode($request->lists)
        // ]);
        Service::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $image,
            'url' => $request->url,
            'scope'=>$request->scope,
            'lists' => json_encode($request->lists)
        ]);

        return redirect()->route('services.index')
            ->with('success', 'Service created successfully');
    }


    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('auth-user.admin.services.edit', compact('service'));
    }


    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $service->update([
            'title' => $request->title,
            'description' => $request->description,
            'url' => $request->url,
            'scope'=>$request->scope,
            'lists' => json_encode($request->lists)
        ]);

        return redirect()->route('services.index')
            ->with('success', 'Service updated successfully');
    }


    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return redirect()->route('services.index')
            ->with('success', 'Service deleted successfully');
    }
}