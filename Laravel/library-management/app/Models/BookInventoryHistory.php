<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\BookCopy;
use App\Models\Borrowing;
use Illuminate\Support\Facades\DB;


class BookInventoryHistory extends Model
{
    protected $table = 'book_inventory_histories';

    protected $primaryKey = 'history_id';

    protected $fillable = [
        'copy_id',
        'item_id',
        'activity_type',
        'description',
        'activity_date',
    ];

    protected $casts = [
        'activity_date' => 'datetime',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class, 'item_id', 'item_id');
    }

    public function bookCopy()
    {
        return $this->belongsTo(BookCopy::class, 'copy_id', 'copy_id');
    }

    public static function backfillExistingHistory(): void
    {
        DB::transaction(function () {

            // Record existing physical copies
            BookCopy::with('book')->each(function ($copy) {

                if (! self::where('copy_id', $copy->copy_id)
                    ->where('activity_type', 'BOOK_ADDED')
                    ->exists()) {

                    self::create([
                        'copy_id' => $copy->copy_id,
                        'item_id' => $copy->item_id,
                        'activity_type' => 'BOOK_ADDED',
                        'description' => 'Book added to inventory.',
                        'activity_date' => $copy->date_added,
                    ]);
                }
            });

            // Reconstruct borrowing activities
            Borrowing::with('bookCopy')->each(function ($borrowing) {

                if (! self::where('copy_id', $borrowing->copy_id)
                    ->where('activity_type', 'BORROWED')
                    ->where('activity_date', $borrowing->borrow_date)
                    ->exists()) {

                    self::create([
                        'copy_id' => $borrowing->copy_id,
                        'item_id' => $borrowing->item_id,
                        'activity_type' => 'BORROWED',
                        'description' => 'Book borrowed by a library member.',
                        'activity_date' => $borrowing->borrow_date,
                    ]);
                }

                if ($borrowing->borrowing_status === 'RETURNED') {

                    if (! self::where('copy_id', $borrowing->copy_id)
                        ->where('activity_type', 'RETURNED')
                        ->where('activity_date', $borrowing->return_date)
                        ->exists()) {

                        self::create([
                            'copy_id' => $borrowing->copy_id,
                            'item_id' => $borrowing->item_id,
                            'activity_type' => 'RETURNED',
                            'description' => 'Book returned to the library.',
                            'activity_date' => $borrowing->return_date,
                        ]);
                    }
                }

                if ($borrowing->borrowing_status === 'LOST') {

                    $lostDate = $borrowing->updated_at ?? now();

                    if (! self::where('copy_id', $borrowing->copy_id)
                        ->where('activity_type', 'MARKED_LOST')
                        ->exists()) {

                        self::create([
                            'copy_id' => $borrowing->copy_id,
                            'item_id' => $borrowing->item_id,
                            'activity_type' => 'MARKED_LOST',
                            'description' => 'Book marked as lost.',
                            'activity_date' => $lostDate,
                        ]);
                    }
                }
            });
        });
    }
}
