<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Http\Controllers\BackupsController;

// 301 Redirects
Route::redirect('genealogy-sites', '/articles/best-genealogy-sites-other-than-ancestry-compared', 301);
Route::redirect('best-genealogy-sites', '/articles/best-genealogy-sites-other-than-ancestry-compared', 301);
Route::redirect('free-genealogy-sites', '/articles/best-genealogy-sites-other-than-ancestry-compared', 301);
Route::redirect('genealogy-sites-other-than-ancestry', '/articles/best-genealogy-sites-other-than-ancestry-compared', 301);
Route::redirect('genealogy-sites-free', '/articles/best-genealogy-sites-other-than-ancestry-compared', 301);
Route::redirect('genealogy-sites-compared', '/articles/best-genealogy-sites-other-than-ancestry-compared', 301);
Route::redirect('genealogy-sites-reviews', '/articles/best-genealogy-sites-other-than-ancestry-compared', 301);
Route::redirect('family-search-public-records', '/articles/best-genealogy-sites-other-than-ancestry-compared', 301);
Route::redirect('ganeology-sites', '/articles/best-genealogy-sites-other-than-ancestry-compared', 301);
Route::redirect('genealogy-archive', '/articles/free-genealogy-archive-websites-search-without-membership', 301);
Route::redirect('genealogy-archives', '/articles/free-genealogy-archive-websites-search-without-membership', 301);
Route::redirect('free-genealogy-archive', '/articles/free-genealogy-archive-websites-search-without-membership', 301);
Route::redirect('ganeology-archive', '/articles/free-genealogy-archive-websites-search-without-membership', 301);
Route::redirect('free-family-tree-search-without-membership', '/articles/free-genealogy-archive-websites-search-without-membership', 301);
Route::redirect('digital-tasbeeh', '/tasbeeh', 301);
Route::redirect('tasbeeh-counter', '/tasbeeh', 301);
Route::redirect('durood-counter', '/tasbeeh', 301);
Route::redirect('salawat-counter', '/tasbeeh', 301);
Route::redirect('shajra-template', '/family-tree-template', 301);
Route::redirect('shajra-maker', '/family-tree-template', 301);
Route::redirect('family-tree-format', '/family-tree-template', 301);
Route::redirect('updates', '/changelog', 301);
Route::redirect('/wadi-e-hussain/list', '/resting-places/list', 301);
Route::redirect('/wadi-e-hussain', '/resting-places/list', 301);
Route::redirect('certificate', '/lineage-certificate', 301);
Route::redirect('apna-shajra-nasab', '/articles/shajra-nasab-check-online-by-name', 301);
Route::redirect('shajra-nasab-online-by-name', '/articles/shajra-nasab-check-online-by-name', 301);
Route::redirect('shajra-attaria-pdf', '/articles/shajra-attaria-silsila-qadria-pdf-download', 301);
Route::redirect('shajra-nasab-guide', '/shajra-nasab', 301);
Route::redirect('shajra-e-nasab', '/articles/shajra-e-nasab', 301);
Route::redirect('frc-nadra-online-check', '/articles/frc-nadra-b-form-id-card-online-check-pakistan', 301);
Route::redirect('b-form-online-check', '/articles/frc-nadra-b-form-id-card-online-check-pakistan', 301);
Route::redirect('nadra-b-form-check-online', '/articles/frc-nadra-b-form-id-card-online-check-pakistan', 301);
Route::redirect('id-card-online-check', '/articles/frc-nadra-b-form-id-card-online-check-pakistan', 301);
Route::redirect('jamabandi-online-check', '/articles/how-to-check-shajra-nasab-online-in-pakistan', 301);
Route::redirect('lineage-genealogy', '/articles/lineage-genealogy-guide', 301);
Route::redirect('genealogy-lineage', '/articles/lineage-genealogy-guide', 301);
Route::redirect('types-of-lineage', '/articles/lineage-genealogy-guide', 301);

// Keyword intelligence redirects (Humanizer verified)
Route::redirect('family-tree-nadra', '/articles/frc-nadra-b-form-id-card-online-check-pakistan', 301);
Route::redirect('family-tree-nadra-online', '/articles/frc-nadra-b-form-id-card-online-check-pakistan', 301);
Route::redirect('family-tree-nadra-online-check', '/articles/frc-nadra-b-form-id-card-online-check-pakistan', 301);
Route::redirect('nadra-family-tree', '/articles/frc-nadra-b-form-id-card-online-check-pakistan', 301);
Route::redirect('family-tree-of-prophet-muhammad', '/articles/prophet-muhammad-family-tree-and-lineage', 301);
Route::redirect('prophet-muhammad-family-tree', '/articles/prophet-muhammad-family-tree-and-lineage', 301);
Route::redirect('family-tree-of-hazrat-imam-hussain', '/articles/hazrat-imam-hussain-family-tree-sons-wives-and-descendants', 301);
Route::redirect('family-tree-imam-hussain', '/articles/hazrat-imam-hussain-family-tree-sons-wives-and-descendants', 301);
Route::redirect('family-tree-of-hazrat-imam-ali', '/articles/hazrat-ali-family-tree-complete-guide', 301);
Route::redirect('family-tree-of-hazrat-ali', '/articles/hazrat-ali-family-tree-complete-guide', 301);
Route::redirect('hazrat-ali-family-tree', '/articles/hazrat-ali-family-tree-complete-guide', 301);
Route::redirect('family-tree-of-imam-ali', '/articles/hazrat-ali-family-tree-complete-guide', 301);
Route::redirect('articles/shajra-e-nasab-pakistan-guide', '/articles/shajra-nasab-check-online-by-name', 301);

Route::redirect('syed-jalaluddin-bukhari-shajra', '/articles/syed-jalaluddin-bukhari-family-tree-shajra', 301);
Route::redirect('family-tree-syed-jalaluddin-bukhari-shajra', '/articles/syed-jalaluddin-bukhari-family-tree-shajra', 301);
Route::redirect('khandani-shajra-nasab', '/articles/shajra-nasab-design-and-family-tree-charts', 301);
Route::redirect('family-tree-shajra-nasab', '/articles/shajra-nasab-design-and-family-tree-charts', 301);

Route::redirect('lineage-genealogy-pdf', '/family-tree-template', 301);
Route::redirect('genealogy-lineage-chart', '/family-tree-template', 301);
Route::redirect('tree', '/users/e30dd88e-f75a-422c-b32e-f6f44e85ea05-ameer-ul-momineen-hazrat-imam-ali-as/tree', 301);
Route::redirect('users/1/tree', '/users/e30dd88e-f75a-422c-b32e-f6f44e85ea05-ameer-ul-momineen-hazrat-imam-ali-as/tree', 301);
Route::redirect('users/1/chart', '/users/e30dd88e-f75a-422c-b32e-f6f44e85ea05-ameer-ul-momineen-hazrat-imam-ali-as/chart', 301);
Route::redirect('users/1', '/users/e30dd88e-f75a-422c-b32e-f6f44e85ea05-ameer-ul-momineen-hazrat-imam-ali-as', 301);
Route::redirect('users/search', '/profile-search', 301);
Route::redirect('isal-e-sawab', '/tasbeeh', 301);
Route::redirect('marriages', '/directory', 301);
Route::redirect('api/ancestors', '/tasbeeh', 301);
Route::redirect('cookies', '/cookie-policy', 301);
Route::redirect('cookies-policy', '/cookie-policy', 301);
Route::redirect('editorial', '/editorial-policy', 301);
Route::redirect('editorial-guidelines', '/editorial-policy', 301);
Route::redirect('articles/isal-e-sawab-complete-guide-fatiha-durood-dua-for-deceased', '/articles/isal-e-sawab-ka-tarika-fatiha-durood-dua-for-deceased', 301);
Route::redirect('articles/what-is-shajra-nasab-definition-and-significance', '/articles/what-is-shajra-nasab-complete-guide-urdu-english', 301);
Route::redirect('articles/shajra-check-online-nadra-and-family-record', '/articles/how-to-check-shajra-nasab-online-in-pakistan', 301);
Route::redirect('articles/shajra-check-online-nadra-and-family-records', '/articles/how-to-check-shajra-nasab-online-in-pakistan', 301);
Route::redirect('articles/syed-subcastes-clans-and-lineage-guide', '/articles/syed-subcastes-clans-complete-lineage-guide', 301);
Route::redirect('articles/shajra-attaria-complete-guide-and-pdf', '/articles/shajra-attaria-silsila-qadria-pdf-download', 301);
Route::redirect('articles/syeda-murtazai-begum-life-lineage-and-family-history', '/articles/murtazai-begum-biography-and-family-lineage', 301);
Route::redirect('articles/naqvi-syed-family-tree-lineage-and-history', '/articles/naqvi-syed-caste-history-family-tree-and-branches', 301);

/**
 * Live counters & Living Memorials: never cached (fresh stats + per-session CSRF token).
 */
Route::get('tasbeeh', 'TasbeehController@index')->name('tasbeeh.index');
Route::post('api/tasbeeh/increment', 'TasbeehController@increment')->name('tasbeeh.increment');
Route::get('api/tasbeeh/stats', 'TasbeehController@stats')->name('tasbeeh.stats');
Route::post('api/ancestors/{id}/isal-e-sawab', 'TasbeehController@recordAncestorPrayer')->name('ancestor.isal_e_sawab');

// Pathway 2: Living Memorials & Isal-e-Sawab API
Route::get('api/ancestors/{id}/tributes', 'MemorialController@getStats')->name('ancestor.tributes.stats');
Route::post('api/ancestors/{id}/tributes', 'MemorialController@recordTribute')->name('ancestor.tributes.record');
Route::get('memorials', 'MemorialController@directory')->name('memorials.index');

/**
 * Public Guest-Cacheable Routes (HTTP Caching & Performance)
 */
Route::group(['middleware' => 'public.cache'], function () {
    Route::get('/', 'UsersController@search');
    Route::view('about', 'pages.about')->name('about');
    Route::view('privacy', 'pages.privacy')->name('privacy');
    Route::view('terms', 'pages.terms')->name('terms');
    Route::view('disclaimer', 'pages.disclaimer')->name('disclaimer');
    Route::view('cookie-policy', 'pages.cookie-policy')->name('cookie-policy');
    Route::view('editorial-policy', 'pages.editorial-policy')->name('editorial-policy');
    Route::get('family-tree-template', function () {
    return view('pages.family-tree-template');
})->name('family-tree-template');
    Route::view('changelog', 'pages.changelog')->name('changelog');
    Route::get('articles', 'ArticleController@index')->name('articles.index');
    Route::get('articles/{slug}', 'ArticleController@show')->name('articles.show');
    Route::get('contact', 'ContactController@index')->name('contact');

    Route::get('lineage-certificate', 'CertificateController@index')->name('certificate.index');
    Route::get('c/{code}', 'CertificateController@show')->name('certificate.show');
    Route::post('lineage-certificate/save', 'CertificateController@save')->name('certificate.save');
    Route::post('lineage-certificate/{code}/track-download', 'CertificateController@trackDownload')->name('certificate.track-download');
    Route::get('shajra-nasab', 'GuideController@shajraNasab')->name('landing.shajra-nasab');
    Route::get('shajra-shareef', 'GuideController@shajraShareef')->name('landing.shajra-shareef');

    Route::get('profile-search', 'UsersController@search')->name('users.search');
    Route::get('directory', 'UsersController@directory')->name('users.directory');
    Route::get('users/{user}', 'UsersController@show')->name('users.show');
    Route::get('users/{user}/chart', 'UsersController@chart')->name('users.chart');
    Route::get('users/{user}/tree', 'UsersController@tree')->name('users.tree');
    Route::get('users/{user}/certificate', 'CertificateController@forUser')->name('users.certificate');
    Route::get('users/{user}/marriages', 'UserMarriagesController@index')->name('users.marriages');
    Route::get('users/{user}/og-image.jpg', 'UsersController@ogImage')->name('users.og-image');

    Route::get('birthdays', 'BirthdayController@index')->name('birthdays.index');
    Route::get('couples/{couple}', ['as' => 'couples.show', 'uses' => 'CouplesController@show']);
    Route::get('/resting-places/list', 'RestingPlaceController@list')->name('resting-places.list');
    Route::get('lineage/{branch}', 'LineageController@show')->name('lineage.show');
    Route::get('guides/how-to-document-syed-family-lineage', 'GuideController@syedLineage')->name('guides.syed-lineage');

    Route::get("/sitemap.xml", "SitemapController@index")->name("sitemap");
    Route::get("/sitemaps/pages.xml", "SitemapController@pages")->name("sitemap.pages");
    Route::get("/sitemaps/articles.xml", "SitemapController@articles")->name("sitemap.articles");
    Route::get("/sitemaps/historical-profiles.xml", "SitemapController@historicalProfiles")->name("sitemap.historical-profiles");
    Route::get("/sitemaps/profiles.xml", "SitemapController@profiles")->name("sitemap.profiles");
    Route::get("/sitemaps/trees.xml", "SitemapController@trees")->name("sitemap.trees");
    Route::get("/sitemaps/charts.xml", "SitemapController@charts")->name("sitemap.charts");
    Route::get("/sitemaps/marriages.xml", "SitemapController@marriages")->name("sitemap.marriages");
    Route::get("/sitemaps/articles.xml", "SitemapController@articles")->name("sitemap.articles");
});

Auth::routes();

Route::group(['middleware' => 'auth'], function () {
    Route::get('password/change', 'Auth\ChangePasswordController@show')->name('password.change');
    Route::post('password/change', 'Auth\ChangePasswordController@update')->name('password.change.update');
});

Route::get('home', 'HomeController@index')->name('home');
Route::get('profile', 'HomeController@index')->name('profile');
Route::post('family-actions/{user}/set-father', 'FamilyActionsController@setFather')->name('family-actions.set-father');
Route::post('family-actions/{user}/set-mother', 'FamilyActionsController@setMother')->name('family-actions.set-mother');
Route::post('family-actions/{user}/add-child', 'FamilyActionsController@addChild')->name('family-actions.add-child');
Route::post('family-actions/{user}/add-wife', 'FamilyActionsController@addWife')->name('family-actions.add-wife');
Route::post('family-actions/{user}/add-husband', 'FamilyActionsController@addHusband')->name('family-actions.add-husband');
Route::post('family-actions/{user}/set-parent', 'FamilyActionsController@setParent')->name('family-actions.set-parent');

Route::get('users/{user}/edit', 'UsersController@edit')->name('users.edit');
Route::patch('users/{user}', 'UsersController@update')->name('users.update');
Route::patch('users/{user}/photo-upload', 'UsersController@photoUpload')->name('users.photo-upload');
Route::delete('users/{user}', 'UsersController@destroy')->name('users.destroy');

/**
 * Couple/Marriages Edit/Update Routes
 */
Route::get('couples/{couple}/edit', ['as' => 'couples.edit', 'uses' => 'CouplesController@edit']);
Route::patch('couples/{couple}', ['as' => 'couples.update', 'uses' => 'CouplesController@update']);

/**
 * Admin only routes
 */
Route::group(['middleware' => 'admin'], function () {
    /**
     * Backup Restore Database Routes
     */
    Route::post('backups/upload', ['as' => 'backups.upload', 'uses' => 'BackupsController@upload']);
    Route::post('backups/{fileName}/restore', ['as' => 'backups.restore', 'uses' => 'BackupsController@restore']);
    Route::get('/backups/download/{fileName}', [BackupsController::class, 'download'])->name('backups.download');
    // Route::get('backups/{fileName}/dl', ['as' => 'backups.download', 'uses' => 'BackupsController@download']);
    Route::resource('backups', 'BackupsController');
    
    //Resting Places
    Route::group(['prefix'=>'resting-places', 'as'=>'resting-places.'], function() {
        Route::get('/', 'RestingPlaceController@index')->name('index');
        Route::get('/create', 'RestingPlaceController@create')->name('create');
        Route::post('/store', 'RestingPlaceController@store')->name('store');
        Route::get('/edit/{id}', 'RestingPlaceController@edit')->name('edit');
        Route::post('/update', 'RestingPlaceController@update')->name('update');
        Route::get('/delete/{id}', 'RestingPlaceController@delete')->name('delete');
    });
    
    //Cemeteries
    Route::group(['prefix'=>'cemeteries', 'as'=>'cemeteries.'], function() {
        Route::get('/', 'CemeteryController@index')->name('index');
        Route::get('/create', 'CemeteryController@create')->name('create');
        Route::post('/store', 'CemeteryController@store')->name('store');
        Route::get('/edit/{id}', 'CemeteryController@edit')->name('edit');
        Route::post('/update', 'CemeteryController@update')->name('update');
        Route::get('/delete/{id}', 'CemeteryController@delete')->name('delete');
    });
});
