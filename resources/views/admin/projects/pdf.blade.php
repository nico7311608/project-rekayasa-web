<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Project</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #dddddd;
            padding: 10px 5px;
            border: 1px solid #000;
            text-align: center;
        }

        td {
            padding: 7px 5px;
            border: 1px solid #000;
            vertical-align: middle;
        }

        .gambar {
            width: 65px;
            height: 45px;
            object-fit: cover;
        }

        .center {
            text-align: center;
        }
    </style>
</head>

<body>

    <h2>DATA PROJECT</h2>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="13%">Gambar</th>
                <th width="20%">Judul</th>
                <th width="35%">Deskripsi</th>
                <th width="13%">Teknologi</th>
                <th width="14%">Status</th>
            </tr>
        </thead>

        <tbody>
           @foreach ($projects as $item)
            <tr>
                <td class="center">
                    {{ $loop->iteration }}
                </td>

                <td class="center">
                    @if ($item->image && file_exists(public_path('images/' . $item->image)))
                        <img
                            src="{{ public_path('images/' . $item->image) }}"
                            class="gambar"
                        >
                    @else
                        -
                    @endif
                </td>

                <td>
                    {{ $item->title }}
                </td>

                <td>
                    {{ $item->description }}
                </td>

                <td>
                    {{ $item->technology }}
                </td>

                <td>
                    {{ $item->status }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>