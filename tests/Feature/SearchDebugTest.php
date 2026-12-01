<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Tạm thời: chẩn đoán lỗi tìm kiếm trên máy Mac. Xóa sau khi xong. */
class SearchDebugTest extends TestCase
{
    use RefreshDatabase;

    public function test_debug(): void
    {
        $this->seed();
        $kw = 'Linh hồn văn hóa đại ngàn';
        $out = [];
        $out[] = 'PHP '.PHP_VERSION.' | sqlite '.DB::selectOne('select sqlite_version() v')->v.' | driver '.DB::getDriverName();
        $out[] = 'kw bytes '.bin2hex($kw).' len '.mb_strlen($kw);
        $title = DB::table('posts')->where('slug', 'am-vang-cong-chieng-linh-hon-van-hoa-dai-ngan')->value('title');
        $out[] = 'title='.$title.' | has kw? '.(str_contains($title, $kw) ? 'yes' : 'NO');
        $out[] = 'LIKE count='.count(DB::select('select id from posts where title like ?', ['%'.$kw.'%']));
        $out[] = 'LIKE ascii count='.count(DB::select('select id from posts where title like ?', ['%Linh%']));
        $out[] = 'published count='.\App\Models\Post::published()->count().' / total '.\App\Models\Post::count();
        $res = $this->get('/tim-kiem?q='.$kw);
        $text = preg_replace('/\s+/', ' ', strip_tags($res->getContent()));
        $out[] = 'HTTP '.$res->getStatusCode().' | has title? '.(str_contains($res->getContent(), 'Âm vang cồng chiêng') ? 'yes' : 'NO');
        $pos = mb_strpos($text, 'Tìm kiếm');
        $out[] = 'page text: '.mb_substr($text, (int) $pos, 400);
        $res2 = $this->get('/tim-kiem?'.http_build_query(['q' => $kw]));
        $out[] = 'encoded query -> has title? '.(str_contains($res2->getContent(), 'Âm vang cồng chiêng') ? 'yes' : 'NO');
        fwrite(STDERR, "\n=== DEBUG ===\n".implode("\n", $out)."\n=== END ===\n");
        $this->assertTrue(true);
    }
}
