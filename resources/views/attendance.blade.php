<!DOCTYPE html>
<html lang="ja">
<head>
    <meta name="robots" content="noindex">
    <meta charset="UTF-8">
    <title>勤怠管理アプリ</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 p-10">
    <h1 class="text-4xl font-bold mb-6">
        勤怠管理アプリ
    </h1>

<div class="flex gap-4 mb-6">

    <form action="/clock-in" method="post">
        @csrf

        <select name="user_id" class="border border-gray-300 rounded px-4 py-2">
            @foreach ($users as $user)
                <option value="{{ $user->id }}">
                    {{ $user->name }}
                </option>
            @endforeach
        </select>

        <button
            type="submit"
            class="bg-blue-500 text-white px-4 py-2 rounded"
        >
            出勤
        </button>
    </form>

    <form action="/clock-out" method="post">
        @csrf

        <select name="user_id" class="border border-gray-300 rounded px-4 py-2">
            @foreach ($users as $user)
                <option value="{{ $user->id }}">
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
        
        <button
            type="submit"
            class="bg-red-500 text-white px-4 py-2 rounded"
        >
            退勤
        </button>
    </form>
</div>
    <div class="bg-white rounded-x1 shadow-md p-4">
        <table class="table-auto border-collapse border border-gray-400 w-full">
            <tr>
                <th class="border border-gray-300 px-4 py-2 bg-gray-500 text-white">
                    ユーザーID
                </th>

                <th class="border border-gray-300 px-4 py-2 bg-gray-500 text-white">
                    出勤時間
                </th>

                <th class="border border-gray-300 px-4 py-2 bg-gray-500 text-white">
                    退勤時間
                </th>

                <th class="border border-gray-300 px-4 py-2 bg-gray-500 text-white">
                    勤務時間
                </th>

                <th class="border border-gray-300 px-4 py-2 bg-gray-500 text-white">
                    状態
                </th>
            </tr>
            @foreach ($attendances as $attendance)
                <tr class="hover:bg-blue-100 transition duration-200">
                    <td class="border border-gray-300 px-4 py-2">
                        {{ $attendance->user->name ?? '不明' }}
                    </td>
                    <td class="border border-gray-300 px-4 py-2">
                        {{ \Carbon\Carbon::parse($attendance->clock_in)->format('m/d H:i')}} 
                    </td>
                    <td class="border border-gray-300 px-4 py-2">
                        {{ $attendance->clock_out
                        ? \Carbon\Carbon::parse($attendance->clock_out)->format('m/d H:i') : '' }}
                    </td>
                    <td class="border border-gray-300 px-4 py-2">
                        {{ $attendance->clock_out
                            ? \Carbon\Carbon::parse($attendance->clock_in)->diff($attendance->clock_out)->format('%h時間%i分')
                            : '--' }}
                    </td>
                    <td class="border border-gray-300 px-4 py-2">
                        @if ($attendance->clock_out)
                            <span class="bg-gray-400 text-white px-2 py-1 rounded">
                                退勤済み
                            </span>
                        @else
                            <span class="bg-green-500 text-white px-2 py-1 rounded">
                                勤務中
                            </span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>
    </div>