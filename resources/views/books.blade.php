<!DOCTYPE html>
<html>
<head>
    <title>Danh sách sách</title>
</head>
<body>

<h2>Danh sách sách - Tác phẩm kinh điển</h2>

<table border="1">
    <tr>
        <th>STT</th>
        <th>Tên sách</th>
        <th>Nhà xuất bản</th>
        <th>Tác giả</th>
        <th>Giá bán</th>
        <th>Hình ảnh</th>
    </tr>

    <?php $stt = 1; ?>

    @foreach($books as $book)
    <tr>
        <td>{{ $stt }}</td>
        <td>{{ $book->tieu_de }}</td>
        <td>{{ $book->nha_xuat_ban }}</td>
        <td>{{ $book->tac_gia }}</td>
        <td>{{ $book->gia_ban }}</td>
        <td>
            <img src="{{ $book->link_anh_bia }}" width="80">
        </td>
    </tr>
    <?php $stt++; ?>
    @endforeach

</table>

</body>
</html>