@php
$class = '';
$dotClass = '';
$text = '';

// Dùng $status (được truyền từ file cha) để quyết định màu sắc và chữ
switch ($status) {
case 'pending':
$class = 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-400';
$dotClass = 'bg-yellow-500';
$text = 'Chờ xác nhận';
break;
case 'confirmed':
$class = 'bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-400';
$dotClass = 'bg-blue-500';
$text = 'Đã xác nhận';
break;
case 'serving':
$class = 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900/20 dark:text-cyan-400';
$dotClass = 'bg-cyan-500';
$text = 'Đang phục vụ';
break;
case 'completed':
$class = 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400';
$dotClass = 'bg-green-500';
$text = 'Hoàn thành';
break;
case 'canceled':
$class = 'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400';
$dotClass = 'bg-red-500';
$text = 'Đã hủy';
break;
case 'no_show':
$class = 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
$dotClass = 'bg-gray-500';
$text = 'Vắng mặt';
break;
default:
$class = 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
$dotClass = 'bg-gray-500';
$text = 'Không rõ';
}
@endphp

{{-- Đây là giao diện (UI) của cái Badge --}}
<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $class }}">
    <span class="w-2 h-2 rounded-full {{ $dotClass }} mr-1.5"></span>
    {{ $text }}
</span>