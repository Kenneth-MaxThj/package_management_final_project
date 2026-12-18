<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\Package as PackageModel;
use App\Models\Transaction as TransactionModel;
use App\Models\User as UserModel;

class PackageController extends Controller
{
    //
    public function index(){
        if(Auth::user()->roles=='admin'){
            $packages = PackageModel::with('user')->latest()->paginate(10);
        } else{
            $packages = PackageModel::where('user_id', Auth::id())->latest()->paginate(10);
        }
        return view('packages.index', compact('packages'));
    }

    public function create(){
        if(Auth::user()->roles != 'admin'){
            abort(403);
        }
        return view('packages.create');
    }

    public function store(Request $request){
        if(Auth::user()->roles != 'admin'){
            abort(403);
        }
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'package_description' => 'required|string|max:255',
            'courier' => 'required|string|max:255',
        ]);
        $code = (string) random_int(10000,99999);
        PackageModel::create([
            'user_id' => $validated['user_id'],
            'package_description' => $validated['package_description'],
            'courier' => $validated['courier'],
            'status' => 'Not yet picked up',
            'receive_code' => $code,
        ]);
        return redirect()->route('packages.index')->with('success','Package Registered Successfully!');
    }

    public function process(Request $request){
        if(Auth::user()->roles != 'admin'){
            abort(403);
        }
        $validated = $request->validate([
            'package_id' => 'required|exists:packages,id',
            'user_id' => 'required|exists:users,id',
            'receive_code' => 'required|exists:packages,receive_code',
        ]);
        TransactionModel::create([
            'package_id' => $validated['package_id'],
            'user_id' => $validated['user_id'],
        ]);

        PackageModel::where('id', $validated['package_id'])->update(['status' => 'taken']);
        return redirect()->route('packages.index')->with('success','Package Received!');
    }
}
