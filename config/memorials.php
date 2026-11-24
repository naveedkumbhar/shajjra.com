<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Living Memorials & Isal-e-Sawab Suite Configuration
    |--------------------------------------------------------------------------
    |
    | Feature flags and settings for Shajjra Ancestor Living Memorials (ایصالِ ثواب)
    |
    */

    'enabled' => env('MEMORIALS_ENABLED', true),
    'allow_guest_contributions' => env('MEMORIALS_ALLOW_GUESTS', true),
    'max_contribution_quantity' => env('MEMORIALS_MAX_QTY', 10),
    'enable_directory' => env('MEMORIALS_DIRECTORY_ENABLED', true),
    'enable_cards' => env('MEMORIALS_CARDS_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Configurable Registry of Allowed Recitation Types
    |--------------------------------------------------------------------------
    */
    'recitations' => [
        'durood' => [
            'id' => 'durood',
            'english_label' => 'Durood Sharif',
            'urdu_label' => 'درود شریف',
            'arabic_name' => 'الصَّلَاةُ عَلَى النَّبِيِّ ﷺ',
            'arabic_text' => 'اللَّهُمَّ صَلِّ عَلَى مُحَمَّدٍ وَعَلَى آلِ مُحَمَّدٍ كَمَا صَلَّيْتَ عَلَى إِبْرَاهِيمَ وَعَلَى آلِ إِبْرَاهِيمَ إِنَّكَ حَمِيدٌ مَجِيدٌ ۝ اللَّهُمَّ بَارِكْ عَلَى مُحَمَّدٍ وَعَلَى آلِ مُحَمَّدٍ كَمَا بَارَكْتَ عَلَى إِبْرَاهِيمَ وَعَلَى آلِ إِبْرَاهِيمَ إِنَّكَ حَمِيدٌ مَجِيدٌ',
            'translation_en' => 'O Allah, bestow Your grace and peace upon Muhammad and upon the family of Muhammad, as You bestowed grace upon Ibrahim and the family of Ibrahim. Indeed, You are Praiseworthy and Glorious.',
            'translation_ur' => 'اے اللہ! رحمت نازل فرما محمد ﷺ پر اور ان کی آل پر جیسا کہ تو نے رحمت نازل فرمائی ابراہیم علیہ السلام پر اور ان کی آل پر، بیشک تو تعریف کے لائق بڑی بزرگی والا ہے۔',
            'order' => 1,
            'enabled' => true,
        ],
        'fatiha' => [
            'id' => 'fatiha',
            'english_label' => 'Surah Al-Fatiha',
            'urdu_label' => 'سورۃ الفاتحہ',
            'arabic_name' => 'سُورَةُ الْفَاتِحَةِ',
            'arabic_text' => 'بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ ۝ الْحَمْدُ لِلَّهِ رَبِّ الْعَالَمِينَ ۝ الرَّحْمَٰنِ الرَّحِيمِ ۝ مَالِكِ يَوْمِ الدِّينِ ۝ إِيَّاكَ نَعْبُدُ وَإِيَّاكَ نَسْتَعِينُ ۝ اهْدِنَا الصِّرَاطَ الْمُسْتَقِيمَ ۝ صِرَاطَ الَّذِينَ أَنْعَمْتَ عَلَيْهِمْ غَيْرِ الْمَغْضُوبِ عَلَيْهِمْ وَلَا الضَّالِّينَ ۝',
            'translation_en' => 'In the name of Allah, the Entirely Merciful, the Especially Merciful. All praise is due to Allah, Lord of the worlds. The Entirely Merciful, the Especially Merciful. Sovereign of the Day of Recompense. It is You we worship and You we ask for help. Guide us to the straight path - The path of those upon whom You have bestowed favor, not of those who have evoked [Your] anger or of those who are astray.',
            'translation_ur' => 'شروع اللہ کے نام سے جو سب پر مہربان ہے بہت رحم کرنے والا ہے۔ تمام تعریفیں اللہ ہی کے لیے ہیں جو تمام جہانوں کا رب ہے۔ جو بڑا مہربان نہایت رحم فرمانے والا ہے۔ جزا کے دن کا مالک ہے۔ ہم تیری ہی عبادت کرتے ہیں اور تجھ ہی سے مدد مانگتے ہیں۔ ہمیں سیدھے راستے پر چلا۔ ان لوگوں کے راستے پر جن پر تو نے انعام فرمایا، نہ کہ ان کے جن پر تیرا غضب ہوا اور نہ گمراہوں کے۔',
            'order' => 2,
            'enabled' => true,
        ],
        'yaseen' => [
            'id' => 'yaseen',
            'english_label' => 'Surah Yaseen',
            'urdu_label' => 'سورۃ یٰس',
            'arabic_name' => 'سُورَةُ يس',
            'arabic_text' => 'بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ ۝ يس ۝ وَالْقُرْآنِ الْحَكِيمِ ۝ إِنَّكَ لَمِنَ الْمُرْسَلِينَ ۝ عَلَىٰ صِرَاطٍ مُسْتَقِيمٍ ۝ تَنْزِيلَ الْعَزِيزِ الرَّحِيمِ ۝ لِتُنْذِرَ قَوْمًا مَا أُنْذِرَ آبَاؤُهُمْ فَهُمْ غَافِلُونَ ۝',
            'translation_en' => 'In the name of Allah, the Entirely Merciful, the Especially Merciful. Ya-Sin. By the wise Quran. Indeed you, [O Muhammad], are from among the messengers, On a straight path. A revelation of the Exalted in Might, the Merciful.',
            'translation_ur' => 'شروع اللہ کے نام سے جو نہایت مہربان بہت رحم والا ہے۔ یٰس۔ قسم ہے حکمت والے قرآن کی۔ یقیناً آپ رسولوں میں سے ہیں۔ سیدھے راستے پر۔ یہ غالب، رحم فرمانے والے کی طرف سے نازل کیا ہوا ہے۔ تاکہ آپ ایسے لوگوں کو ڈرائیں جن کے باپ دادا نہیں ڈرائے گئے تھے سو وہ غافل ہیں۔',
            'order' => 3,
            'enabled' => true,
        ],
        'dua' => [
            'id' => 'dua',
            'english_label' => 'Dua-e-Maghfirat',
            'urdu_label' => 'دعائے مغفرت',
            'arabic_name' => 'دُعَاءُ الْمَغْفِرَةِ وَالرَّحْمَةِ',
            'arabic_text' => 'اللَّهُمَّ اغْفِرْ لِحَيِّنَا وَمَيِّتِنَا، وَشَاهِدِنَا وَغَائِبِنَا، وَصَغِيرِنَا وَكَبِيرِنَا، وَذَكَرِنَا وَأُنْثَانَا، اللَّهُمَّ مَنْ أَحْيَيْتَهُ مِنَّا فَأَحْيِهِ عَلَى الْإِسْلَامِ، وَمَنْ تَوَفَّيْتَهُ مِنَّا فَتَوَفَّهُ عَلَى الْإِيمَانِ، اللَّهُمَّ لَا تَحْرِمْنَا أَجْرَهُ، وَلَا تُضِلَّنَا بَعْدَهُ ۝',
            'translation_en' => 'O Allah, forgive our living and our deceased, our present and our absent, our young and our elderly, our males and our females. O Allah, whomever You keep alive among us, let him live upon Islam, and whomever You cause to die, let him die upon faith. O Allah, do not deprive us of his reward and do not lead us astray after him.',
            'translation_ur' => 'اے اللہ! بخش دے ہمارے زندوں کو اور ہمارے مردوں کو، اور ہمارے حاضر کو اور ہمارے غائب کو، اور ہمارے چھوٹوں کو اور ہمارے بڑوں کو، اور ہمارے مردوں کو اور ہماری عورتوں کو۔ اے اللہ! ہم میں سے جس کو تو زندہ رکھے اسے اسلام پر زندہ رکھ اور جس کو تو موت دے اسے ایمان پر موت دے۔ اے اللہ! ہمیں اس کے اجر سے محروم نہ فرما اور اس کے بعد ہمیں گمراہ نہ کر۔',
            'order' => 4,
            'enabled' => true,
        ],
    ],
];
