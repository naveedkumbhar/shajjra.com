<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Response;

class SitemapController extends Controller
{
    /**
     * Master Sitemap Index (conforms to sitemaps.org sitemapindex protocol).
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $xml = Cache::remember('shajjra_sitemap_index_xml', 86400, function () {
            $baseUrl = rtrim(config('app.url', 'https://shajjra.com'), '/');
            $now = date('Y-m-d');

            // Curated sitemaps prioritizing high-value editorial content, guides, and pillar pages
            $sitemaps = [
                $baseUrl . '/sitemaps/pages.xml',
                $baseUrl . '/sitemaps/articles.xml',
                $baseUrl . '/sitemaps/historical-profiles.xml',
                // Raw database nodes temporarily omitted during editorial review
                // $baseUrl . '/sitemaps/profiles.xml',
                // $baseUrl . '/sitemaps/trees.xml',
                // $baseUrl . '/sitemaps/charts.xml',
                // $baseUrl . '/sitemaps/marriages.xml',
            ];

            $output = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $output .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

            foreach ($sitemaps as $loc) {
                $output .= '  <sitemap>' . "\n";
                $output .= '    <loc>' . htmlspecialchars($loc) . '</loc>' . "\n";
                $output .= '    <lastmod>' . $now . '</lastmod>' . "\n";
                $output .= '  </sitemap>' . "\n";
            }

            $output .= '</sitemapindex>';
            return $output;
        });

        return Response::make($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    /**
     * Static Pages and Directory Alphabet Landing Pages.
     *
     * @return \Illuminate\Http\Response
     */
    public function pages()
    {
        $xml = Cache::remember('shajjra_sitemap_pages_xml', 86400, function () {
            $baseUrl = rtrim(config('app.url', 'https://shajjra.com'), '/');
            $now = date('Y-m-d');

            $staticPages = [
                ['loc' => $baseUrl . '/', 'priority' => '1.0', 'changefreq' => 'daily', 'lastmod' => $now],
                ['loc' => $baseUrl . '/tasbeeh', 'priority' => '0.9', 'changefreq' => 'daily', 'lastmod' => $now],
                ['loc' => $baseUrl . '/memorials', 'priority' => '0.9', 'changefreq' => 'daily', 'lastmod' => $now],
                ['loc' => $baseUrl . '/directory', 'priority' => '0.9', 'changefreq' => 'daily', 'lastmod' => $now],
                ['loc' => $baseUrl . '/lineage-certificate', 'priority' => '0.9', 'changefreq' => 'weekly', 'lastmod' => $now],
                ['loc' => $baseUrl . '/shajra-nasab', 'priority' => '0.9', 'changefreq' => 'weekly', 'lastmod' => $now],
                ['loc' => $baseUrl . '/shajra-shareef', 'priority' => '0.9', 'changefreq' => 'weekly', 'lastmod' => $now],
                ['loc' => $baseUrl . '/about', 'priority' => '0.8', 'changefreq' => 'monthly', 'lastmod' => $now],
                ['loc' => $baseUrl . '/lineage/zaidi-sadaat-talhar', 'priority' => '0.9', 'changefreq' => 'weekly', 'lastmod' => $now],
                ['loc' => $baseUrl . '/guides/how-to-document-syed-family-lineage', 'priority' => '0.9', 'changefreq' => 'monthly', 'lastmod' => $now],
                ['loc' => $baseUrl . '/articles', 'priority' => '0.8', 'changefreq' => 'weekly', 'lastmod' => $now],
                ['loc' => $baseUrl . '/family-tree-template', 'priority' => '0.8', 'changefreq' => 'weekly', 'lastmod' => $now],
                ['loc' => $baseUrl . '/changelog', 'priority' => '0.7', 'changefreq' => 'weekly', 'lastmod' => $now],
                ['loc' => $baseUrl . '/birthdays', 'priority' => '0.8', 'changefreq' => 'daily', 'lastmod' => $now],
                ['loc' => $baseUrl . '/resting-places/list', 'priority' => '0.8', 'changefreq' => 'monthly', 'lastmod' => $now],
                ['loc' => $baseUrl . '/contact', 'priority' => '0.6', 'changefreq' => 'monthly', 'lastmod' => $now],
                ['loc' => $baseUrl . '/privacy', 'priority' => '0.6', 'changefreq' => 'monthly', 'lastmod' => $now],
                ['loc' => $baseUrl . '/cookie-policy', 'priority' => '0.6', 'changefreq' => 'monthly', 'lastmod' => $now],
                ['loc' => $baseUrl . '/editorial-policy', 'priority' => '0.7', 'changefreq' => 'monthly', 'lastmod' => $now],
                ['loc' => $baseUrl . '/disclaimer', 'priority' => '0.6', 'changefreq' => 'monthly', 'lastmod' => $now],
                ['loc' => $baseUrl . '/terms', 'priority' => '0.6', 'changefreq' => 'monthly', 'lastmod' => $now],
            ];

            // Directory alphabet landing pages with recorded members
            foreach (range('A', 'Z') as $letter) {
                $hasMember = User::where(function ($sq) use ($letter) {
                    $sq->where('name', 'like', $letter . '%')
                       ->orWhere('nickname', 'like', $letter . '%')
                       ->orWhereRaw("REGEXP_REPLACE(name, '^(Syed|Syeda|Hazrat|Ameer-Ul-Momineen)[[:space:]]+', '') LIKE ?", [$letter . '%']);
                })->exists();

                if ($hasMember) {
                    $staticPages[] = [
                        'loc' => $baseUrl . '/directory?letter=' . $letter,
                        'priority' => '0.7',
                        'changefreq' => 'weekly',
                        'lastmod' => $now,
                    ];
                }
            }

            return $this->buildUrlset($staticPages);
        });

        return Response::make($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    /**
     * User Profiles with Keyword Slugs.
     *
     * @return \Illuminate\Http\Response
     */
    public function profiles()
    {
        $xml = Cache::remember('shajjra_sitemap_profiles_xml', 86400, function () {
            $baseUrl = rtrim(config('app.url', 'https://shajjra.com'), '/');
            $users = User::select('id', 'name', 'updated_at', 'created_at')->orderBy('id')->get();

            $entries = [];
            foreach ($users as $user) {
                $lastmod = ($user->updated_at ?? $user->created_at ?? now())->format('Y-m-d');
                $entries[] = [
                    'loc' => $baseUrl . '/users/' . $user->slug,
                    'priority' => '0.8',
                    'changefreq' => 'weekly',
                    'lastmod' => $lastmod,
                ];
            }

            return $this->buildUrlset($entries);
        });

        return Response::make($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    /**
     * Family Trees for Users with Children/Descendants.
     *
     * @return \Illuminate\Http\Response
     */
    public function trees()
    {
        $xml = Cache::remember('shajjra_sitemap_trees_xml', 86400, function () {
            $baseUrl = rtrim(config('app.url', 'https://shajjra.com'), '/');

            $parentIdsWithChildren = User::whereNotNull('father_id')->pluck('father_id')
                ->merge(User::whereNotNull('mother_id')->pluck('mother_id'))
                ->unique()
                ->flip()
                ->toArray();

            $users = User::select('id', 'name', 'updated_at', 'created_at')->orderBy('id')->get();
            $entries = [];

            foreach ($users as $user) {
                if (isset($parentIdsWithChildren[$user->id])) {
                    $lastmod = ($user->updated_at ?? $user->created_at ?? now())->format('Y-m-d');
                    $entries[] = [
                        'loc' => $baseUrl . '/users/' . $user->slug . '/tree',
                        'priority' => '0.7',
                        'changefreq' => 'weekly',
                        'lastmod' => $lastmod,
                    ];
                }
            }

            return $this->buildUrlset($entries);
        });

        return Response::make($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    /**
     * Pedigree Charts for Users with Paternal/Maternal Ancestry.
     *
     * @return \Illuminate\Http\Response
     */
    public function charts()
    {
        $xml = Cache::remember('shajjra_sitemap_charts_xml', 86400, function () {
            $baseUrl = rtrim(config('app.url', 'https://shajjra.com'), '/');
            $users = User::select('id', 'name', 'father_id', 'mother_id', 'updated_at', 'created_at')
                ->where(function ($q) {
                    $q->whereNotNull('father_id')->orWhereNotNull('mother_id');
                })
                ->orderBy('id')
                ->get();

            $entries = [];
            foreach ($users as $user) {
                $lastmod = ($user->updated_at ?? $user->created_at ?? now())->format('Y-m-d');
                $entries[] = [
                    'loc' => $baseUrl . '/users/' . $user->slug . '/chart',
                    'priority' => '0.7',
                    'changefreq' => 'monthly',
                    'lastmod' => $lastmod,
                ];
            }

            return $this->buildUrlset($entries);
        });

        return Response::make($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    /**
     * Marriages List for Married Members.
     *
     * @return \Illuminate\Http\Response
     */
    public function marriages()
    {
        $xml = Cache::remember('shajjra_sitemap_marriages_xml', 86400, function () {
            $baseUrl = rtrim(config('app.url', 'https://shajjra.com'), '/');

            $userIdsWithMarriages = [];
            try {
                $userIdsWithMarriages = DB::table('couples')->pluck('husband_id')
                    ->merge(DB::table('couples')->pluck('wife_id'))
                    ->unique()
                    ->flip()
                    ->toArray();
            } catch (\Exception $e) {
                // Table does not exist or empty
            }

            $users = User::select('id', 'name', 'updated_at', 'created_at')->orderBy('id')->get();
            $entries = [];

            foreach ($users as $user) {
                if (isset($userIdsWithMarriages[$user->id])) {
                    $lastmod = ($user->updated_at ?? $user->created_at ?? now())->format('Y-m-d');
                    $entries[] = [
                        'loc' => $baseUrl . '/users/' . $user->slug . '/marriages',
                        'priority' => '0.6',
                        'changefreq' => 'monthly',
                        'lastmod' => $lastmod,
                    ];
                }
            }

            if (empty($entries)) {
                abort(404, 'No marriages recorded');
            }

            return $this->buildUrlset($entries);
        });

        return Response::make($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    /**
     * Curated Historical Profiles Sitemap (Ahl al-Bayt & Documented Patriarchs).
     *
     * @return \Illuminate\Http\Response
     */
    public function historicalProfiles()
    {
        $xml = Cache::remember('shajjra_sitemap_historical_profiles_xml', 86400, function () {
            $baseUrl = rtrim(config('app.url', 'https://shajjra.com'), '/');
            $users = User::select('id', 'name', 'father_id', 'bio', 'updated_at', 'created_at')
                ->orderBy('id')
                ->get();

            $entries = [];
            foreach ($users as $user) {
                if ($user->isIndexableHistoricalFigure()) {
                    $lastmod = ($user->updated_at ?? $user->created_at ?? now())->format('Y-m-d');
                    $entries[] = [
                        'loc' => $baseUrl . '/users/' . $user->slug,
                        'priority' => '0.8',
                        'changefreq' => 'monthly',
                        'lastmod' => $lastmod,
                    ];
                }
            }

            return $this->buildUrlset($entries);
        });

        return Response::make($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    /**
     * Historical Articles / Blog Hub Sitemap.
     *
     * @return \Illuminate\Http\Response
     */
    public function articles()
    {
        $xml = Cache::remember('shajjra_sitemap_articles_xml', 86400, function () {
            $baseUrl = rtrim(config('app.url', 'https://shajjra.com'), '/');
            $now = date('Y-m-d');

            $entries = [
                ['loc' => $baseUrl . '/articles', 'priority' => '0.8', 'changefreq' => 'weekly', 'lastmod' => $now],
            ];

            $articles = ArticleController::getArticles();
            foreach ($articles as $article) {
                $entries[] = [
                    'loc' => $baseUrl . '/articles/' . $article['slug'],
                    'priority' => '0.7',
                    'changefreq' => 'monthly',
                    'lastmod' => $article['updated_at'] ?? $article['published_at'],
                ];
            }

            return $this->buildUrlset($entries);
        });

        return Response::make($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    /**
     * Helper to render XML urlset string.
     *
     * @param  array  $entries
     * @return string
     */
    protected function buildUrlset(array $entries): string
    {
        $output = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $output .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($entries as $entry) {
            $output .= '  <url>' . "\n";
            $output .= '    <loc>' . htmlspecialchars($entry['loc']) . '</loc>' . "\n";
            $output .= '    <lastmod>' . ($entry['lastmod'] ?? date('Y-m-d')) . '</lastmod>' . "\n";
            $output .= '    <changefreq>' . ($entry['changefreq'] ?? 'monthly') . '</changefreq>' . "\n";
            $output .= '    <priority>' . ($entry['priority'] ?? '0.5') . '</priority>' . "\n";
            $output .= '  </url>' . "\n";
        }

        $output .= '</urlset>';
        return $output;
    }
}
