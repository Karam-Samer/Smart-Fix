<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Client;
use App\Models\Fixer;
use App\Models\Order;
use App\Models\SystemMoneyTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $authAdmin = auth()->guard('admin')->user();

        $admins = Admin::where('id', '!=', $authAdmin->id)->paginate(9, pageName: 'admins-page');
        $approvedFixers = Fixer::where('approved', true)->paginate(9, pageName: 'approved-fixers-page');
        $notApprovedFixers = Fixer::where('approved', false)->paginate(9, pageName: 'not-approved-fixers-page');
        $clients = Client::paginate(9, pageName: 'clients-page');

        $pendingOrders = Order::with('client:id,name', 'fixer:id,name')->where('status', 'pending')->paginate(9, pageName: 'pending-orders-page');
        $reviewingOrders = Order::with('client:id,name', 'fixer:id,name')->where('status', 'reviewing')->paginate(9, pageName: 'reviewing-orders-page');
        $pricedOrders = Order::with('client:id,name', 'fixer:id,name')->where('status', 'priced')->paginate(9, pageName: 'priced-orders-page');
        $acceptedOrders = Order::with('client:id,name', 'fixer:id,name')->where('status', 'accepted')->paginate(9, pageName: 'accepted-orders-page');
        $refusedOrders = Order::with('client:id,name', 'fixer:id,name')->where('status', 'refused')->paginate(9, pageName: 'refused-orders-page');
        $finishedOrders = Order::with('client:id,name', 'fixer:id,name')->where('status', 'finished')->paginate(9, pageName: 'finished-orders-page');

        $moneyTransactions = SystemMoneyTransaction::with('client:id,name', 'receiver:id,name')->paginate(9, pageName: 'money-transactions-page');

        $data = [
            'admins' => $admins,
            'approvedFixers' => $approvedFixers,
            'notApprovedFixers' => $notApprovedFixers,
            'clients' => $clients,
            'pendingOrders' => $pendingOrders,
            'reviewingOrders' => $reviewingOrders,
            'pricedOrders' => $pricedOrders,
            'acceptedOrders' => $acceptedOrders,
            'refusedOrders' => $refusedOrders,
            'finishedOrders' => $finishedOrders,
            'moneyTransactions' => $moneyTransactions,
        ];
        return dd($data);
        return view('pages.dashboard', compact('data'));
    }

    public function toggleBanned(Request $request)
    {
        $request->validate([
            'user_type' => ['required', 'in:admins,fixers,clients']
        ]);

        $request->validate([
            'user_id' => ['required', "exists:{$request->user_type},id"]
        ]);

        $user = DB::table($request->user_type)->where('id', $request->user_id)->first();

        $userBanned = !$user->is_banned;

        DB::table($request->user_type)->where('id', $request->user_id)->update(['is_banned' => $userBanned]);

        return redirect()->back()->with([
            'success' => 'User status updated successfully.',
            'user_banned' => $userBanned
        ]);
    }



    public function toggleFixerApproval(Request $request)
    {
        $request->validate([
            'fixer_id' => ['required', 'exists:fixers,id']
        ]);

        $fixer = Fixer::find($request->fixer_id);
        $fixer->approved = !$fixer->approved;
        $fixer->save();

        return redirect()->back()->with('success', 'Fixer approved successfully.');
    }

    public function getOrderDetails(Request $request)
    {
        $request->validate([
            'order_id' => ['required', 'exists:orders,id']
        ]);

        $order = Order::with('client:id,name', 'fixer:id,name')->find($request->order_id);

        return response()->json([
            'order' => $order
        ]);
    }
}
