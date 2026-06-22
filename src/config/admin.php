<?php

use App\Models\{Article, Category, Page, Video, Gallery, Infographic, League, Team, Standing, Fixture, Scorer, Poll, PollOption, Subscriber};

return [
    'groups' => ['المحتوى', 'الوسائط', 'البطولات', 'التفاعل'],

    'resources' => [

        'articles' => [
            'model' => Article::class, 'group' => 'المحتوى', 'icon' => 'i-ball',
            'label' => 'الأخبار', 'singular' => 'خبر',
            'columns' => [
                ['key' => 'image', 'label' => 'الصورة', 'image' => true],
                ['key' => 'title', 'label' => 'العنوان'],
                ['key' => 'category.name', 'label' => 'التصنيف', 'badge' => true],
                ['key' => 'is_breaking', 'label' => 'عاجل', 'bool' => true],
                ['key' => 'is_featured', 'label' => 'مميز', 'bool' => true],
                ['key' => 'views', 'label' => 'المشاهدات'],
                ['key' => 'published_at', 'label' => 'النشر', 'date' => true],
            ],
            'fields' => [
                ['name' => 'title', 'type' => 'text', 'label' => 'العنوان', 'required' => true, 'full' => true],
                ['name' => 'category_id', 'type' => 'select', 'label' => 'التصنيف', 'options_model' => Category::class, 'option_label' => 'name', 'required' => true],
                ['name' => 'status', 'type' => 'select', 'label' => 'الحالة', 'options' => ['published' => 'منشور', 'draft' => 'مسودة']],
                ['name' => 'excerpt', 'type' => 'textarea', 'label' => 'المقتطف', 'full' => true],
                ['name' => 'body', 'type' => 'richtext', 'label' => 'المحتوى', 'full' => true],
                ['name' => 'image', 'type' => 'image', 'label' => 'الصورة', 'dir' => 'articles', 'full' => true],
                ['name' => 'published_at', 'type' => 'datetime', 'label' => 'تاريخ النشر'],
                ['name' => 'is_breaking', 'type' => 'toggle', 'label' => 'خبر عاجل'],
                ['name' => 'is_featured', 'type' => 'toggle', 'label' => 'مميز (الهيرو)'],
            ],
        ],

        'categories' => [
            'model' => Category::class, 'group' => 'المحتوى', 'icon' => 'i-grid',
            'label' => 'التصنيفات', 'singular' => 'تصنيف',
            'columns' => [
                ['key' => 'name', 'label' => 'الاسم'],
                ['key' => 'key', 'label' => 'المعرّف', 'badge' => true],
                ['key' => 'order', 'label' => 'الترتيب'],
            ],
            'fields' => [
                ['name' => 'name', 'type' => 'text', 'label' => 'الاسم', 'required' => true],
                ['name' => 'key', 'type' => 'text', 'label' => 'المعرّف (إنجليزي)', 'required' => true, 'hint' => 'يُستخدم في الرابط: eg / sa / intl'],
                ['name' => 'color', 'type' => 'color', 'label' => 'اللون'],
                ['name' => 'badge_class', 'type' => 'select', 'label' => 'شكل الشارة', 'options' => ['cat-eg' => 'أحمر', 'cat-sa' => 'أخضر', 'cat-intl' => 'أزرق', 'cat-report' => 'بنفسجي', 'cat-gold' => 'ذهبي']],
                ['name' => 'order', 'type' => 'number', 'label' => 'الترتيب'],
            ],
        ],

        'pages' => [
            'model' => Page::class, 'group' => 'المحتوى', 'icon' => 'i-grid',
            'label' => 'الصفحات', 'singular' => 'صفحة',
            'columns' => [
                ['key' => 'title', 'label' => 'العنوان'],
                ['key' => 'key', 'label' => 'المعرّف', 'badge' => true],
                ['key' => 'updated_at', 'label' => 'آخر تعديل', 'date' => true],
            ],
            'fields' => [
                ['name' => 'title', 'type' => 'text', 'label' => 'العنوان', 'required' => true],
                ['name' => 'key', 'type' => 'text', 'label' => 'المعرّف', 'required' => true, 'hint' => 'مثل: about'],
                ['name' => 'meta_description', 'type' => 'text', 'label' => 'وصف ميتا (SEO)', 'full' => true],
                ['name' => 'body', 'type' => 'richtext', 'label' => 'المحتوى', 'full' => true],
            ],
        ],

        'videos' => [
            'model' => Video::class, 'group' => 'الوسائط', 'icon' => 'i-play',
            'label' => 'الفيديوهات', 'singular' => 'فيديو',
            'columns' => [
                ['key' => 'thumbnail', 'label' => 'الصورة', 'image' => true],
                ['key' => 'title', 'label' => 'العنوان'],
                ['key' => 'category', 'label' => 'القسم', 'badge' => true],
                ['key' => 'duration', 'label' => 'المدة'],
                ['key' => 'published_at', 'label' => 'النشر', 'date' => true],
            ],
            'fields' => [
                ['name' => 'title', 'type' => 'text', 'label' => 'العنوان', 'required' => true, 'full' => true],
                ['name' => 'category', 'type' => 'select', 'label' => 'القسم', 'options' => ['goals' => 'أهداف', 'docs' => 'وثائقيات', 'interviews' => 'لقاءات']],
                ['name' => 'duration', 'type' => 'text', 'label' => 'المدة (مثل 04:18)'],
                ['name' => 'url', 'type' => 'text', 'label' => 'رابط الفيديو (يوتيوب مثلًا)', 'full' => true],
                ['name' => 'thumbnail', 'type' => 'image', 'label' => 'الصورة المصغّرة', 'dir' => 'videos', 'full' => true],
                ['name' => 'published_at', 'type' => 'datetime', 'label' => 'تاريخ النشر'],
            ],
        ],

        'galleries' => [
            'model' => Gallery::class, 'group' => 'الوسائط', 'icon' => 'i-grid',
            'label' => 'ألبومات الصور', 'singular' => 'ألبوم',
            'columns' => [
                ['key' => 'cover', 'label' => 'الغلاف', 'image' => true],
                ['key' => 'title', 'label' => 'العنوان'],
                ['key' => 'published_at', 'label' => 'النشر', 'date' => true],
            ],
            'fields' => [
                ['name' => 'title', 'type' => 'text', 'label' => 'العنوان', 'required' => true, 'full' => true],
                ['name' => 'cover', 'type' => 'image', 'label' => 'صورة الغلاف', 'dir' => 'galleries'],
                ['name' => 'images', 'type' => 'images', 'label' => 'صور الألبوم', 'dir' => 'galleries', 'full' => true],
                ['name' => 'published_at', 'type' => 'datetime', 'label' => 'تاريخ النشر'],
            ],
        ],

        'infographics' => [
            'model' => Infographic::class, 'group' => 'الوسائط', 'icon' => 'i-chart',
            'label' => 'إنفوجرافيك', 'singular' => 'إنفوجرافيك',
            'columns' => [
                ['key' => 'image', 'label' => 'الصورة', 'image' => true],
                ['key' => 'title', 'label' => 'العنوان'],
                ['key' => 'published_at', 'label' => 'النشر', 'date' => true],
            ],
            'fields' => [
                ['name' => 'title', 'type' => 'text', 'label' => 'العنوان', 'required' => true, 'full' => true],
                ['name' => 'image', 'type' => 'image', 'label' => 'الصورة', 'dir' => 'infographics', 'full' => true],
                ['name' => 'published_at', 'type' => 'datetime', 'label' => 'تاريخ النشر'],
            ],
        ],

        'leagues' => [
            'model' => League::class, 'group' => 'البطولات', 'icon' => 'i-trophy',
            'label' => 'الدوريات', 'singular' => 'دوري',
            'columns' => [
                ['key' => 'name', 'label' => 'الاسم'],
                ['key' => 'key', 'label' => 'المعرّف', 'badge' => true],
                ['key' => 'order', 'label' => 'الترتيب'],
            ],
            'fields' => [
                ['name' => 'name', 'type' => 'text', 'label' => 'الاسم', 'required' => true],
                ['name' => 'key', 'type' => 'text', 'label' => 'المعرّف (إنجليزي)', 'required' => true],
                ['name' => 'logo', 'type' => 'image', 'label' => 'الشعار', 'dir' => 'leagues'],
                ['name' => 'order', 'type' => 'number', 'label' => 'الترتيب'],
            ],
        ],

        'teams' => [
            'model' => Team::class, 'group' => 'البطولات', 'icon' => 'i-trophy',
            'label' => 'الفرق', 'singular' => 'فريق',
            'columns' => [
                ['key' => 'name', 'label' => 'الفريق'],
                ['key' => 'league.name', 'label' => 'الدوري', 'badge' => true],
                ['key' => 'color', 'label' => 'اللون'],
            ],
            'fields' => [
                ['name' => 'league_id', 'type' => 'select', 'label' => 'الدوري', 'options_model' => League::class, 'option_label' => 'name', 'required' => true],
                ['name' => 'name', 'type' => 'text', 'label' => 'اسم الفريق', 'required' => true],
                ['name' => 'color', 'type' => 'color', 'label' => 'لون الفريق'],
            ],
        ],

        'standings' => [
            'model' => Standing::class, 'group' => 'البطولات', 'icon' => 'i-chart',
            'label' => 'جداول الترتيب', 'singular' => 'صف ترتيب',
            'columns' => [
                ['key' => 'team.name', 'label' => 'الفريق'],
                ['key' => 'league.name', 'label' => 'الدوري', 'badge' => true],
                ['key' => 'played', 'label' => 'لعب'],
                ['key' => 'won', 'label' => 'فاز'],
                ['key' => 'drawn', 'label' => 'تعادل'],
                ['key' => 'lost', 'label' => 'خسر'],
                ['key' => 'points', 'label' => 'نقاط'],
            ],
            'fields' => [
                ['name' => 'league_id', 'type' => 'select', 'label' => 'الدوري', 'options_model' => League::class, 'option_label' => 'name', 'required' => true],
                ['name' => 'team_id', 'type' => 'select', 'label' => 'الفريق', 'options_model' => Team::class, 'option_label' => 'name', 'required' => true],
                ['name' => 'played', 'type' => 'number', 'label' => 'لعب'],
                ['name' => 'won', 'type' => 'number', 'label' => 'فاز'],
                ['name' => 'drawn', 'type' => 'number', 'label' => 'تعادل'],
                ['name' => 'lost', 'type' => 'number', 'label' => 'خسر'],
                ['name' => 'goals_for', 'type' => 'number', 'label' => 'له'],
                ['name' => 'goals_against', 'type' => 'number', 'label' => 'عليه'],
                ['name' => 'points', 'type' => 'number', 'label' => 'النقاط'],
                ['name' => 'form', 'type' => 'text', 'label' => 'آخر 5 (fw fd fl ...)', 'hint' => 'fw=فوز fd=تعادل fl=خسارة'],
            ],
        ],

        'fixtures' => [
            'model' => Fixture::class, 'group' => 'البطولات', 'icon' => 'i-ball',
            'label' => 'المباريات', 'singular' => 'مباراة',
            'columns' => [
                ['key' => 'league.name', 'label' => 'الدوري', 'badge' => true],
                ['key' => 'homeTeam.name', 'label' => 'المضيف'],
                ['key' => 'awayTeam.name', 'label' => 'الضيف'],
                ['key' => 'status', 'label' => 'الحالة', 'badge' => true],
                ['key' => 'day', 'label' => 'اليوم', 'badge' => true],
            ],
            'fields' => [
                ['name' => 'league_id', 'type' => 'select', 'label' => 'الدوري', 'options_model' => League::class, 'option_label' => 'name', 'required' => true],
                ['name' => 'home_team_id', 'type' => 'select', 'label' => 'الفريق المضيف', 'options_model' => Team::class, 'option_label' => 'name', 'required' => true],
                ['name' => 'away_team_id', 'type' => 'select', 'label' => 'الفريق الضيف', 'options_model' => Team::class, 'option_label' => 'name', 'required' => true],
                ['name' => 'day', 'type' => 'select', 'label' => 'اليوم', 'options' => ['yesterday' => 'أمس', 'today' => 'اليوم', 'tomorrow' => 'غدًا']],
                ['name' => 'status', 'type' => 'select', 'label' => 'الحالة', 'options' => ['upcoming' => 'قادمة', 'live' => 'مباشر', 'finished' => 'انتهت']],
                ['name' => 'kickoff_at', 'type' => 'datetime', 'label' => 'موعد المباراة'],
                ['name' => 'home_score', 'type' => 'number', 'label' => 'هدف المضيف'],
                ['name' => 'away_score', 'type' => 'number', 'label' => 'هدف الضيف'],
                ['name' => 'minute', 'type' => 'number', 'label' => 'الدقيقة (للمباشر)'],
            ],
        ],

        'scorers' => [
            'model' => Scorer::class, 'group' => 'البطولات', 'icon' => 'i-ball',
            'label' => 'الهدّافون', 'singular' => 'هدّاف',
            'columns' => [
                ['key' => 'name', 'label' => 'اللاعب'],
                ['key' => 'team', 'label' => 'الفريق'],
                ['key' => 'league.name', 'label' => 'الدوري', 'badge' => true],
                ['key' => 'goals', 'label' => 'الأهداف'],
            ],
            'fields' => [
                ['name' => 'league_id', 'type' => 'select', 'label' => 'الدوري', 'options_model' => League::class, 'option_label' => 'name', 'required' => true],
                ['name' => 'name', 'type' => 'text', 'label' => 'اسم اللاعب', 'required' => true],
                ['name' => 'team', 'type' => 'text', 'label' => 'الفريق'],
                ['name' => 'goals', 'type' => 'number', 'label' => 'عدد الأهداف'],
            ],
        ],

        'polls' => [
            'model' => Poll::class, 'group' => 'التفاعل', 'icon' => 'i-chart',
            'label' => 'الاستطلاعات', 'singular' => 'استطلاع',
            'columns' => [
                ['key' => 'question', 'label' => 'السؤال'],
                ['key' => 'is_active', 'label' => 'مفعّل', 'bool' => true],
            ],
            'fields' => [
                ['name' => 'question', 'type' => 'text', 'label' => 'السؤال', 'required' => true, 'full' => true],
                ['name' => 'is_active', 'type' => 'toggle', 'label' => 'مفعّل (يظهر في الموقع)'],
            ],
        ],

        'poll_options' => [
            'model' => PollOption::class, 'group' => 'التفاعل', 'icon' => 'i-chart',
            'label' => 'خيارات الاستطلاع', 'singular' => 'خيار',
            'columns' => [
                ['key' => 'label', 'label' => 'الخيار'],
                ['key' => 'poll.question', 'label' => 'الاستطلاع', 'badge' => true],
                ['key' => 'votes', 'label' => 'الأصوات'],
            ],
            'fields' => [
                ['name' => 'poll_id', 'type' => 'select', 'label' => 'الاستطلاع', 'options_model' => Poll::class, 'option_label' => 'question', 'required' => true],
                ['name' => 'label', 'type' => 'text', 'label' => 'نص الخيار', 'required' => true],
                ['name' => 'votes', 'type' => 'number', 'label' => 'عدد الأصوات'],
            ],
        ],

        'subscribers' => [
            'model' => Subscriber::class, 'group' => 'التفاعل', 'icon' => 'i-mail',
            'label' => 'المشتركون', 'singular' => 'مشترك',
            'columns' => [
                ['key' => 'email', 'label' => 'البريد الإلكتروني'],
                ['key' => 'created_at', 'label' => 'تاريخ الاشتراك', 'date' => true],
            ],
            'fields' => [
                ['name' => 'email', 'type' => 'email', 'label' => 'البريد الإلكتروني', 'required' => true],
            ],
        ],

    ],
];
