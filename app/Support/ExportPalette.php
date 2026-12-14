<?php

namespace App\Support;

class ExportPalette
{
    public const PRIMARY = '1E5AA8'; // أزرق اللوجو (رأس الجدول الرئيسي)

    public const PRIMARY_LIGHT = 'E8F0FA'; // خلفية صف البيانات الرئيسي

    public const PRIMARY_TEXT = '1B3A5C';

    public const PRIMARY_DARK = '154785'; // نص الاسم / العنوان

    public const SECONDARY = '4A86C5'; // رأس الجداول الفرعية (الوظائف)

    public const TAB = '154785'; // لون تاب الشيت

    public const ROW_BASE = 'FFFFFF';

    public const ROW_ALT = 'F3F7FC';

    public const BORDER = 'D3E0EF';

    public const LINK = '1D4ED8';

    public const HEADER_TEXT = 'FFFFFF';

    // status => [background, font]
    public const STATUS_COLORS = [
        'apply' => ['D1FAE5', '065F46'],
        'submittedcv' => ['DBEAFE', '1E40AF'],
    ];

    public const STATUS_DEFAULT = ['F1F5F9', '475569'];
}
