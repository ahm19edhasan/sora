<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use App\Models\Subscription;

class SubscriptionsController extends Controller
{
    /**
     * @var \App\Http\Model\Subscription
     */

    public function index()
    {
        $subscriptions = Subscription::all();

        foreach ($subscriptions as $subscription) {
            $subscription = Subscription::get('id');
        }

        $user = User::where('id', Auth::user()->id)->get();

        return view('Home.subscription.index', compact('subscriptions', 'user'));
    }

    /**
     * To Change subscription_id In users Table
     * @param Illuminate\Http\Request $request
     */
    public function update(Request $request, $id)
    {
        $subscriptions = Subscription::findorFail($id);
        dd($request->sub_id);
    }


}
