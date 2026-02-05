<?php

namespace App\Http\Controllers;

use App\Models\GemaBooks;
use App\Models\GemaLoan;
use App\Models\GemaReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    public function store(Request $request, GemaBooks $book)
    {
        // 1. Cek User Login (Opsional jika sudah di-handle middleware, tapi aman ada disini)
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Cek apakah user pernah meminjam & sudah mengembalikan
        $hasBorrowed = GemaLoan::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->where('status', 'returned')
            ->exists();

        if (!$hasBorrowed) {
            // UBAH DISINI: Jangan return JSON, tapi redirect back dengan pesan error
            return redirect()->back()->with('error', 'Anda harus meminjam dan mengembalikan buku ini terlebih dahulu untuk memberi ulasan.');
        }

        if (Auth::user()->role !== 'member') {
            return redirect()->back()->with('error', 'Hanya member yang boleh memberi ulasan.');
        }

        // 3. Validasi Input
        $validator = Validator::make($request->all(), [
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validator->fails()) {
            // UBAH DISINI: Kembalikan error validasi ke form agar muncul tulisan merah
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // 4. Cek apakah sudah pernah review
        $existingReview = GemaReview::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->exists();

        if ($existingReview) {
            // UBAH DISINI: Jangan return JSON
            return redirect()->back()->with('error', 'Anda sudah pernah memberikan ulasan untuk buku ini.');
        }

        // 5. Simpan Review
        GemaReview::create([
            'book_id' => $book->id,
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        // 6. Sukses (Ini yang tadi Anda ubah, sudah benar)
        return redirect()->back()->with('success', 'Terima kasih atas ulasan Anda!');
    }
}