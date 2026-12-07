<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

use App\Models\User;
use App\Models\Transaction;


class BankController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        return view('bank.index', compact('user'));    
    }

    /**
     * Show the form for creating a new resource.
     */
    public function showDeposit()
    {
        return view('bank.deposit');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function deposit(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        DB::transaction(function() use($validated) {
            $user = Auth::user();

            $user = $user->newQuery()
                        ->lockForUpdate()
                        ->findOrFail($user->id);

            $user->balance += $validated['amount'];

            $user->save();

            Transaction::create([
                'user_id' => $user->id,
                'type' => 'deposit',
                'amount' => $validated['amount'],
                'balance_after' => $user->balance,
            ]);
        });


        return redirect()->route('index')
                    ->with('success', 'Money deposited successfully');

    }

    /**
     * Display the specified resource.
     */
    public function showWithdraw()
    {
        return view('bank.withdraw');
    }

    public function withdraw(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        DB::transaction(function () use ($validated) {
            $user = Auth::user()
                        ->newQuery()
                        ->lockForUpdate()
                        ->findOrFail(Auth::id());

            if ($user->balance < $validated['amount']) {
                throw
                    \Illuminate\Validation\ValidationException::withMessages([
                        'amount' => 'Insufficient account balance.',
                    ]);
            }

            $user->balance -= $validated['amount'];

            $user->save();

            // Save withdrawal transaction
            Transaction::create([
                'user_id' => $user->id,
                'type' => 'withdrawal',
                'amount' => $validated['amount'],
                'balance_after' => $user->balance,
            ]);
        });

        return redirect()->route('index')
            ->with('success', 'Money withdrawn successfully!');
    }

    public function statement()
    {
        $user = Auth::user();

        $transactions = Auth::user()
                    ->transactions()
                    ->with('relatedUser')
                    ->latest()
                    ->paginate(5);


        return view('bank.statement', compact('transactions', 'user'));

    }


    public function showTransfer()
    {
        return view('bank.transfer');

    }

    public function transfer(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
            'amount' => 'required|numeric|min:0.01',
        ]);


        $senderId = Auth::id();

        $recipient = User::where('email', $validated['email'])->firstOrFail();

        if ($senderId === $recipient->id){
            throw ValidationException::withMessages([
                'email' => 'You cannot transfer money to yourself',
            ]);
        }


        DB::transaction(function () use($senderId, $recipient, $validated) {
            $users = User::whereIn('id', [$senderId, $recipient->id])
                        ->orderBy('id')
                        ->lockForUpdate()
                        ->get()
                        ->keyBy('id');

            $sender = $users->get($senderId);

            $receiver = $users->get($recipient->id);

            $amount = (float) $validated['amount'];


            if ($sender->balance < $amount)
                {
                    throw ValidationException::withMessages([
                        'amount' => 'Insufficient account balance',
                    ]);
                }

                $sender->balance -= $amount;
                $receiver->balance += $amount;

                $sender->save();
                $receiver->save();


                Transaction::create([
                'user_id' => $sender->id,
                'related_user_id' => $receiver->id,
                'type' => 'transfer_sent',
                'amount' => $amount,
                'balance_after' => $sender->balance,

                ]);

                Transaction::create([
                    'user_id' => $receiver->id,
                    'related_user_id' => $sender->id,
                    'type' => 'transfer_from',
                    'amount' => $amount,
                    'balance_after' => $receiver->balance,
                ]);
        
        });

        return redirect()->route('index')
                        ->with('success', 'Money transfered successfully');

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
