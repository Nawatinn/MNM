<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Book;
use App\Models\Category;

class BookController extends Controller
{
    function tacphamkinhdien()
        {
            $category = Category::where('ten_the_loai', 'Tác phẩm kinh điển')->first();

            $books = Book::where('the_loai', $category->id)->get();

            return view('books', compact('books'));
        }
    function themtheloai()
    {
        $data = [
            "id" => 4,
            "ten_the_loai" => "Trinh thám"
        ];

        DB::table("dm_the_loai")->insert($data);

        return "Thêm thành công";
    }

    function suatheloai()
    {
        $data = ["ten_the_loai"=>"Văn học"];
        DB::table("dm_the_loai")->where("id",4)
        ->update($data);

        return "Sửa thành công";
    }

     function xoatheloai()
    {
        DB::table("dm_the_loai")->where("id",4)
        ->delete();
        return "Xóa thành công";
    }
}
