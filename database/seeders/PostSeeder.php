<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@tapchi.vn')->firstOrFail();
        // Tạo lại chuyên mục bài mẫu nếu đã bị xóa/đổi slug (tránh lỗi thiếu chuyên mục và link /chuyen-muc/van-hoa bị 404).
        foreach ([
            'tin-tuc' => 'Tin tức', 'chuong-trinh' => 'Chương trình',
            'van-hoa' => 'Văn hóa', 'nghe-thuat' => 'Nghệ thuật',
        ] as $slug => $name) {
            Category::firstOrCreate(['slug' => $slug], [
                'name' => $name, 'show_in_menu' => false, 'show_in_footer' => false,
                'sort_order' => (int) Category::max('sort_order') + 1,
            ]);
        }
        $categories = Category::pluck('id', 'slug');

        foreach ($this->posts() as $i => $p) {
            // Ngày đăng không bao giờ ở tương lai (để bài luôn hiển thị).
            $publishedAt = Carbon::parse($p['date'])->min(now()->subMinute());

            Post::updateOrCreate(
                ['slug' => $p['slug']],
                [
                    'category_id' => $categories[$p['category']],
                    'user_id' => $admin->id,
                    'title' => $p['title'],
                    'layout' => $p['layout'] ?? 'plain',
                    'designer_name' => $p['designer'] ?? null,
                    'hero_script_title' => $p['hero_script'],
                    'hero_main_title' => $p['hero_main'],
                    'excerpt' => $p['excerpt'],
                    'content' => $p['content'],
                    'thumbnail' => 'images/demo/'.$p['thumb'],
                    'banner_image' => 'images/demo/'.$p['banner'],
                    'author_name' => $p['author'],
                    'views' => $p['views'],
                    'is_featured_home' => $p['featured'] ?? false,
                    'is_sidebar_highlight' => $p['sidebar'] ?? false,
                    'status' => Post::STATUS_PUBLISHED,
                    'published_at' => $publishedAt,
                ]
            );
        }

        $this->applyDesignContent();
    }

    /** Ghi đè nội dung/tiêu đề/ngày giờ/tác giả bằng nội dung nguyên văn lấy từ file thiết kế (.ai). */
    private function applyDesignContent(): void
    {
        $data = require database_path('seeders/data/articles.php');

        foreach ($data as $slug => $a) {
            $post = Post::where('slug', $slug)->first();
            if (! $post) {
                continue;
            }

            $post->fill([
                'title' => $a['title'],
                'layout' => $a['layout'],
                'author_name' => $a['author'],
                'designer_name' => $a['designer'],
                'source_name' => $a['source'],
                'content' => $a['content'],
                'published_at' => Carbon::parse($a['date'])->min(now()->subMinute()),
            ]);

            foreach (['hero_script' => 'hero_script_title', 'hero_main' => 'hero_main_title', 'excerpt' => 'excerpt'] as $key => $column) {
                if (isset($a[$key])) {
                    $post->{$column} = $a[$key];
                }
            }

            $post->save();
        }
    }

    /** @param  string[]  $paragraphs */
    private function html(array $paragraphs): string
    {
        return collect($paragraphs)->map(fn ($p) => str_starts_with($p, '<') ? $p : '<p>'.$p.'</p>')->implode("\n");
    }

    private function posts(): array
    {
        return [
            // ---------- Bài chi tiết theo mockup ----------
            [
                'slug' => 'am-vang-cong-chieng-linh-hon-van-hoa-dai-ngan',
                'title' => 'Âm vang cồng chiêng - Linh hồn văn hóa đại ngàn',
                'layout' => 'hero',
                'designer' => 'Minh Phan',
                'category' => 'nghe-thuat',
                'hero_script' => 'Nghệ thuật',
                'hero_main' => 'CỒNG CHIÊNG',
                'excerpt' => 'Trong đời sống văn hóa của người Ê Đê, cồng chiêng là loại hình nghệ thuật truyền thống có vị trí quan trọng, gắn bó mật thiết với các nghi lễ, lễ hội và sinh hoạt cộng đồng.',
                'thumb' => 'content-2.jpg',
                'banner' => 'article-hero.jpg',
                'author' => 'Minh Hồng',
                'views' => 5120,
                'date' => '2026-10-21 08:00:00',
                'content' => $this->html([
                    'Trong đời sống văn hóa của người Ê Đê, cồng chiêng là loại hình nghệ thuật truyền thống có vị trí quan trọng, gắn bó mật thiết với các nghi lễ, lễ hội và sinh hoạt cộng đồng. Những chiếc chiêng bằng đồng với kích thước, âm sắc khác nhau tạo nên hệ thống âm thanh phong phú, khi trầm lắng, khi rộn ràng, góp phần hình thành không gian văn hóa đặc trưng của buôn làng Tây Nguyên.',
                    'Cồng chiêng không đơn thuần là nhạc cụ phục vụ biểu diễn mà còn mang ý nghĩa tinh thần sâu sắc. Âm thanh của chiêng xuất hiện trong nhiều dịp quan trọng như lễ mừng lúa mới, lễ cúng sức khỏe, lễ cưới và các hoạt động cộng đồng. Mỗi dịp sử dụng đều có bối cảnh, mục đích và cách thức diễn tấu riêng, phản ánh quan niệm sống cũng như đời sống tín ngưỡng của người Ê Đê.',
                    'Nghệ thuật cồng chiêng được thể hiện qua cách phối hợp giữa các nhạc công, nhịp điệu và sắc thái âm thanh của từng chiếc chiêng. Trong một dàn chiêng, mỗi người đảm nhận một phần diễn tấu nhất định, tạo nên sự liên kết giữa các âm thanh riêng lẻ. Để tạo thành một bản hòa tấu hoàn chỉnh, người chơi cần nắm vững nhịp điệu, biết lắng nghe và phối hợp nhịp nhàng với những thành viên còn lại. Điểm đặc sắc của nghệ thuật này nằm ở tính cộng đồng, khi mỗi cá nhân cùng góp phần tạo nên một chỉnh thể âm nhạc thống nhất.',
                    '<img src="/images/demo/art-1.jpg" alt="Dàn chiêng trình diễn giữa sương sớm Tây Nguyên">',
                    'Đối với người Ê Đê, cồng chiêng còn gắn liền với những quan niệm về thế giới thần linh và mối quan hệ giữa con người với tự nhiên. Trong một số nghi lễ, tiếng chiêng được sử dụng để thể hiện lòng thành kính, gửi gắm lời cầu mong sức khỏe, bình an và cuộc sống no đủ. Âm thanh cồng chiêng vì thế vượt ra ngoài phạm vi giải trí, trở thành một phần trong đời sống tín ngưỡng và tinh thần của cộng đồng.',
                    'Không gian diễn tấu cồng chiêng cũng là nơi các thành viên gặp gỡ, giao lưu và chia sẻ những giá trị văn hóa chung. Khi tiếng chiêng vang lên, người dân cùng tham gia vào các hoạt động tập thể, từ biểu diễn, múa hát đến những nghi thức truyền thống. Những trải nghiệm ấy góp phần củng cố mối quan hệ cộng đồng, đồng thời lưu giữ ký ức và bản sắc được hình thành qua nhiều thế hệ.',
                    'Trong bối cảnh đời sống hiện đại có nhiều thay đổi, việc bảo tồn nghệ thuật cồng chiêng đang trở thành vấn đề được cộng đồng và các cơ quan văn hóa quan tâm. Một số người trẻ ngày nay ít có cơ hội tiếp xúc thường xuyên với môi trường diễn tấu truyền thống, trong khi việc học chơi cồng chiêng đòi hỏi thời gian thực hành và sự hướng dẫn trực tiếp từ những người có kinh nghiệm. Nếu thiếu sự trao truyền, kỹ năng diễn tấu và những hiểu biết gắn với từng bài chiêng có thể dần bị mai một.',
                    '<img src="/images/demo/art-2.jpg" alt="Nghệ nhân múa chiêng trong ánh hoàng hôn">',
                    'Để duy trì di sản, cần tạo điều kiện cho nghệ nhân truyền dạy kỹ thuật diễn tấu, tổ chức các hoạt động sinh hoạt văn hóa tại buôn làng và khuyến khích thanh thiếu niên tham gia các đội cồng chiêng. Bên cạnh đó, việc ghi chép, lưu trữ tư liệu âm thanh, hình ảnh và giới thiệu nghệ thuật cồng chiêng thông qua các chương trình giao lưu cũng góp phần đưa di sản đến gần hơn với cộng đồng.',
                    'Nghệ thuật cồng chiêng của người Ê Đê là một phần quan trọng trong kho tàng văn hóa Tây Nguyên. Giữ gìn tiếng chiêng không chỉ là bảo tồn một loại hình âm nhạc truyền thống mà còn là duy trì những giá trị tinh thần, tri thức và sự gắn kết cộng đồng. Khi tiếng chiêng vẫn được thực hành trong đời sống và tiếp tục vang lên qua bàn tay của thế hệ trẻ, di sản ấy sẽ có thêm sức sống trong xã hội hiện đại.',
                ]),
            ],

            // ---------- Bài bố cục "banner" (dải ảnh + ảnh ghép) ----------
            [
                'slug' => 'van-hoa-nguoi-e-de',
                'title' => 'Văn hóa người Ê Đê',
                'layout' => 'banner',
                'designer' => 'Minh Phan',
                'category' => 'van-hoa',
                'hero_script' => null,
                'hero_main' => null,
                'excerpt' => 'Khám phá những giá trị truyền thống làm nên bản sắc người Ê Đê.',
                'thumb' => 'art-3.jpg',
                'banner' => 'article3-hero.jpg',
                'author' => 'Minh Hồng',
                'views' => 1200,
                'date' => '2026-10-27 10:30:00',
                'content' => $this->html([
                    '<div class="art-collage"><img src="/images/demo/art-9.jpg" alt="Điệu múa của các thiếu nữ Ê Đê"><img src="/images/demo/art-8.jpg" alt="Sinh hoạt bên nhà sàn"><img src="/images/demo/art-7.jpg" alt="Toàn cảnh hồ và núi rừng Tây Nguyên"></div>',
                    'Người Ê Đê là một trong những dân tộc thiểu số sinh sống lâu đời tại Tây Nguyên, tập trung đông ở tỉnh Đắk Lắk. Qua quá trình hình thành và phát triển, cộng đồng đã xây dựng nên một nền văn hóa đặc sắc, gắn với đời sống buôn làng, núi rừng và những lễ nghi truyền thống.',
                    'Quan hệ gia đình, dòng họ theo chế độ mẫu hệ là nét nổi bật trong văn hóa Ê Đê. Người phụ nữ giữ vai trò trung tâm trong gia đình, quản lý tài sản và nối dõi dòng họ, còn người đàn ông đảm nhận vai trò chủ lễ, giữ gìn luật tục và đại diện cho gia đình trong cộng đồng.',
                    '<img src="/images/demo/art-3.jpg" alt="Bếp lửa ấm giữa nhà dài">',
                    'Một nét đặc trưng khác là kiến trúc nhà dài. Ngôi nhà sàn kéo dài theo thế hệ, bên trong có gian khách rộng và nhiều gian ngủ nhỏ. Bếp lửa luôn là trung tâm của sinh hoạt, nơi mọi người quây quần, kể khan, uống rượu cần và trao truyền những câu chuyện của buôn làng.',
                    'Ngày nay, người Ê Đê vẫn gìn giữ nhiều giá trị truyền thống cùng với những đổi thay của đời sống hiện đại. Nghề dệt thổ cẩm, nghệ thuật cồng chiêng và các lễ hội được cộng đồng chung tay bảo tồn, trở thành điểm nhấn thu hút du khách khi đến với Tây Nguyên.',
                    '<img src="/images/demo/art-4.jpg" alt="Hồ nước giữa đại ngàn">',
                    'Giữa núi rừng xanh thẳm, những giá trị ấy là nguồn lực tinh thần để các thế hệ người Ê Đê tiếp tục sống, sáng tạo và hội nhập mà vẫn giữ trọn bản sắc của mình.',
                ]),
            ],

            // ---------- 2 bài lớn đầu trang chủ ----------
            [
                'slug' => 'le-hoi-truyen-thong-cua-nguoi-e-de-giua-dai-ngan',
                'title' => 'Lễ hội truyền thống của người Ê Đê giữa đại ngàn',
                'category' => 'tin-tuc',
                'hero_script' => 'Lễ hội',
                'hero_main' => 'TRUYỀN THỐNG',
                'excerpt' => 'Mỗi mùa lúa mới, buôn làng người Ê Đê lại rộn ràng trong những lễ hội truyền thống với tiếng chiêng, tiếng trống và điệu múa của các thiếu nữ.',
                'thumb' => 'featured-1.jpg',
                'banner' => 'featured-1.jpg',
                'author' => 'Ban biên tập',
                'views' => 3200,
                'featured' => true,
                'date' => '2026-11-12 09:00:00',
                'content' => $this->html([
                    'Mỗi mùa lúa mới, buôn làng người Ê Đê lại rộn ràng trong những lễ hội truyền thống. Giữa đại ngàn Tây Nguyên, tiếng chiêng, tiếng trống hòa cùng điệu múa của các thiếu nữ, tạo nên không khí vừa trang nghiêm vừa tưng bừng.',
                    '<img src="/images/demo/art-6.jpg" alt="Đoàn rước lễ hội dưới lá cờ đỏ sao vàng">',
                    'Lễ hội không chỉ là dịp để cộng đồng tạ ơn thần linh, cầu mong mùa màng bội thu mà còn là cơ hội để các thế hệ gặp gỡ, trao truyền tri thức, phong tục và những câu chuyện về lịch sử của buôn làng.',
                    'Trong đoàn rước, người ta mang theo cây nêu, nhà mồ thu nhỏ và các nhạc cụ truyền thống đi qua các con đường làng. Trang phục thổ cẩm nhiều màu sắc, những chiếc vòng đồng và âm thanh cồng chiêng vang xa khiến lễ hội trở thành một bức tranh sống động của văn hóa Tây Nguyên.',
                    '<img src="/images/demo/art-5.jpg" alt="Đoàn rước lễ hội trong ngày hội làng">',
                    'Mỗi lễ hội của người Ê Đê đều mang một ý nghĩa riêng, nhưng tất cả cùng gặp nhau ở tinh thần tri ân thiên nhiên, niềm tin tâm linh và tình cảm gắn bó cộng đồng. Từ những mùa lúa chín vàng đến ánh lửa ấm áp và tiếng chiêng ngân vang, tất cả đã tạo nên một không gian văn hóa đặc sắc của đại ngàn.',
                ]),
            ],
            [
                'slug' => 'nghe-thuat-dien-tau-cong-chieng-trong-doi-song-nguoi-e-de',
                'title' => 'Nghệ thuật diễn tấu cồng chiêng trong đời sống Ê Đê',
                'category' => 'nghe-thuat',
                'hero_script' => 'Nghệ thuật',
                'hero_main' => 'CỒNG CHIÊNG',
                'excerpt' => 'Mỗi dàn chiêng là một cộng đồng thu nhỏ: người chơi phải biết lắng nghe, giữ nhịp và hòa mình vào âm thanh chung của buôn làng.',
                'thumb' => 'featured-2.jpg',
                'banner' => 'featured-2.jpg',
                'author' => 'Ban biên tập',
                'views' => 2900,
                'featured' => true,
                'date' => '2026-11-05 14:30:00',
                'content' => $this->html([
                    'Trong đời sống người Ê Đê, diễn tấu cồng chiêng là một nghệ thuật đòi hỏi sự phối hợp tinh tế. Mỗi chiếc chiêng giữ một âm sắc riêng; khi được đặt cạnh nhau và gõ theo nhịp, chúng tạo nên những bản hòa âm vừa trầm hùng vừa tha thiết.',
                    'Người chơi thường được học từ thuở nhỏ, theo dõi cha ông và các nghệ nhân trong buôn. Họ phải thuộc từng bài chiêng gắn với từng nghi lễ: bài mừng lúa mới, bài đón khách, bài tiễn người đã khuất. Mỗi bài có tiết tấu, cách bước chân và cách đặt tay khác nhau.',
                    'Chính sự gắn kết giữa người chơi với nhau khiến cồng chiêng trở thành biểu tượng của tinh thần cộng đồng: không ai có thể tạo nên bản nhạc nếu thiếu những người xung quanh.',
                ]),
            ],

            // ---------- 4 bài cột "Tin nổi bật" ----------
            [
                'slug' => 'giu-nhip-khung-cua-gin-giu-sac-mau-van-hoa-trang-phuc-e-de',
                'title' => 'Giữ nhịp khung cửi, gìn giữ sắc màu văn hóa trang phục Ê Đê',
                'category' => 'van-hoa',
                'hero_script' => 'Văn hóa',
                'hero_main' => 'DỆT THỔ CẨM',
                'excerpt' => 'Từng tấm thổ cẩm được dệt nên từ bàn tay khéo léo của phụ nữ Ê Đê, lưu giữ cả ký ức và bản sắc của cộng đồng.',
                'thumb' => 'side-1.jpg',
                'banner' => 'banner-van-hoa.jpg',
                'author' => 'Ngọc Dũng',
                'views' => 2400,
                'sidebar' => true,
                'date' => '2026-11-18 08:15:00',
                'content' => $this->html([
                    'Bên khung cửi gỗ dưới chân nhà dài, người phụ nữ Ê Đê miệt mài đưa thoi, đạp go, từng sợi chỉ nhiều màu lần lượt hiện lên thành những họa tiết quen thuộc: hình sóng nước, hình cây rừng, hình chiếc chiêng và những dải hoa văn rực rỡ.',
                    'Mỗi họa tiết trên tấm thổ cẩm đều mang ý nghĩa riêng, gắn với quan niệm về vũ trụ, về cuộc sống và mong ước của cộng đồng. Trang phục dệt tay vì thế không chỉ để mặc mà còn là cách kể chuyện của một dân tộc.',
                    'Ngày nay, nhiều hợp tác xã dệt thổ cẩm được thành lập, vừa tạo sinh kế cho phụ nữ, vừa giúp thế hệ trẻ tiếp cận nghề truyền thống. Giữ nhịp khung cửi cũng chính là giữ nhịp cho văn hóa buôn làng.',
                ]),
            ],
            [
                'slug' => 'nha-dai-e-de-dau-an-kien-truc-doc-dao-cua-nguoi-dan-vung-nui',
                'title' => 'Nhà dài Ê Đê – Dấu ấn kiến trúc độc đáo của người dân vùng núi',
                'category' => 'van-hoa',
                'hero_script' => 'Văn hóa',
                'hero_main' => 'NHÀ DÀI Ê ĐÊ',
                'excerpt' => 'Ngôi nhà dài trên cột cao là không gian sống chung của nhiều thế hệ, phản ánh tổ chức xã hội theo chế độ mẫu hệ của người Ê Đê.',
                'thumb' => 'side-2.jpg',
                'banner' => 'banner-van-hoa.jpg',
                'author' => 'Hương Lan',
                'views' => 2100,
                'sidebar' => true,
                'date' => '2026-11-15 10:00:00',
                'content' => $this->html([
                    'Nhà dài là nét kiến trúc đặc trưng của người Ê Đê. Ngôi nhà sàn kéo dài theo chiều ngang, mái lợp tranh uốn cong, cầu thang gỗ đặt ở hai đầu, tạo nên hình ảnh quen thuộc giữa buôn làng.',
                    'Bên trong, không gian được chia thành gian khách – nơi tổ chức sinh hoạt cộng đồng – và các gian ngủ của từng gia đình nhỏ. Chiều dài của ngôi nhà tăng lên khi gia đình có thêm con gái lập gia đình, phản ánh vai trò trung tâm của người phụ nữ trong chế độ mẫu hệ.',
                    'Việc gìn giữ nhà dài không chỉ là bảo tồn kiến trúc mà còn là bảo tồn lối sống cộng đồng, nơi người già truyền lại kinh nghiệm và người trẻ học cách sống hòa hợp với nhau.',
                ]),
            ],
            [
                'slug' => 'the-he-tre-tiep-noi-di-san-lan-toa-am-vang-van-hoa-dan-toc-e-de',
                'title' => 'Thế hệ trẻ tiếp nối di sản, lan tỏa âm vang văn hóa dân tộc Ê Đê',
                'category' => 'chuong-trinh',
                'hero_script' => 'Chương trình',
                'hero_main' => 'THẾ HỆ TRẺ',
                'excerpt' => 'Những lớp học cồng chiêng ngay trong buôn làng đang giúp nhiều bạn trẻ tìm lại niềm tự hào về văn hóa của dân tộc mình.',
                'thumb' => 'side-3.jpg',
                'banner' => 'banner-cong-chieng.jpg',
                'author' => 'Khải Đình',
                'views' => 1800,
                'sidebar' => true,
                'date' => '2026-11-10 16:45:00',
                'content' => $this->html([
                    'Mỗi buổi chiều cuối tuần, tiếng chiêng lại vang lên từ nhà dài của buôn. Ở đó, các nghệ nhân lớn tuổi kiên nhẫn hướng dẫn từng em nhỏ cách cầm dùi, cách giữ nhịp và cách lắng nghe nhau khi hòa tấu.',
                    'Những lớp học như vậy được duy trì nhờ sự phối hợp giữa chính quyền địa phương, nhà trường và cộng đồng. Nhiều học sinh sau khi tham gia đã trở thành thành viên của các đội chiêng, biểu diễn trong các dịp lễ hội và chương trình giao lưu văn hóa.',
                    'Khi thế hệ trẻ chủ động tiếp nối, di sản không còn là ký ức của người đi trước mà trở thành một phần của đời sống hôm nay.',
                ]),
            ],
            [
                'slug' => 'nghi-le-truyen-thong-noi-hoi-tu-niem-tin-va-ban-sac-cong-dong',
                'title' => 'Nghi lễ truyền thống – Nơi hội tụ niềm tin và bản sắc cộng đồng',
                'category' => 'van-hoa',
                'hero_script' => 'Văn hóa',
                'hero_main' => 'NGHI LỄ TRUYỀN THỐNG',
                'excerpt' => 'Từ lễ cúng bến nước đến lễ mừng lúa mới, các nghi lễ là sợi dây gắn kết con người với thần linh, thiên nhiên và với nhau.',
                'thumb' => 'side-4.jpg',
                'banner' => 'banner-van-hoa.jpg',
                'author' => 'Mai Hoa',
                'views' => 1500,
                'sidebar' => true,
                'date' => '2026-11-02 07:30:00',
                'content' => $this->html([
                    'Trong quan niệm của người Ê Đê, mọi vật đều có linh hồn. Vì vậy, các nghi lễ gắn với đời người và chu kỳ mùa vụ luôn giữ vị trí đặc biệt: lễ cúng bến nước, lễ mừng lúa mới, lễ bỏ mả, lễ cầu mưa…',
                    'Mỗi nghi lễ có một chủ lễ – thường là già làng hoặc thầy cúng – cùng các nghi thức, vật phẩm và lời khấn được truyền lại qua nhiều đời. Không gian lễ thường có tiếng chiêng, rượu cần và sự tham gia của cả cộng đồng.',
                    'Qua nghi lễ, người dân bày tỏ lòng biết ơn, gửi gắm ước nguyện bình an và củng cố ý thức thuộc về buôn làng của mình.',
                ]),
            ],

            // ---------- 6 bài "ĐỌC NHIỀU" ----------
            [
                'slug' => 've-dep-nguoi-phu-nu-e-de-trong-khong-gian-nha-dai',
                'title' => 'Vẻ đẹp người phụ nữ Ê Đê trong không gian nhà dài',
                'category' => 'van-hoa',
                'hero_script' => 'Văn hóa',
                'hero_main' => 'PHỤ NỮ Ê ĐÊ',
                'excerpt' => 'Trong xã hội mẫu hệ, người phụ nữ Ê Đê giữ vai trò trung tâm của gia đình và dòng tộc.',
                'thumb' => 'pop-1.jpg',
                'banner' => 'banner-van-hoa.jpg',
                'author' => 'Hương Lan',
                'views' => 9800,
                'date' => '2026-09-20 09:00:00',
                'content' => $this->html([
                    'Trong ngôi nhà dài, người phụ nữ Ê Đê là người giữ lửa, giữ tài sản và giữ nếp nhà. Dòng họ được tính theo mẹ, con gái là người kế thừa ngôi nhà và những nghi lễ trong gia đình.',
                    'Vẻ đẹp của họ không chỉ ở trang phục thổ cẩm nền đen điểm hoa văn đỏ, trắng, vàng mà còn ở sự đảm đang, thông minh và vai trò trong việc gìn giữ phong tục.',
                ]),
            ],
            [
                'slug' => 'trang-phuc-e-de-dau-an-ban-sac-qua-tung-duong-net',
                'title' => 'Trang phục Ê Đê – Dấu ấn bản sắc qua từng đường nét',
                'category' => 'van-hoa',
                'hero_script' => 'Văn hóa',
                'hero_main' => 'TRANG PHỤC Ê ĐÊ',
                'excerpt' => 'Mỗi đường thêu, mỗi dải hoa văn trên trang phục là một cách kể chuyện về nguồn cội và quan niệm của người Ê Đê.',
                'thumb' => 'pop-2.jpg',
                'banner' => 'banner-van-hoa.jpg',
                'author' => 'Ngọc Dũng',
                'views' => 8700,
                'date' => '2026-09-12 09:00:00',
                'content' => $this->html([
                    'Trang phục truyền thống của người Ê Đê thường có nền chàm đen, điểm các dải hoa văn đỏ, trắng, vàng chạy ngang thân áo và váy. Những đường nét ấy được dệt bằng tay, đòi hỏi sự tỉ mỉ và kiên nhẫn.',
                    'Trong các dịp lễ hội, phụ nữ còn đeo thêm vòng cổ, vòng tay bằng đồng hoặc hạt cườm; nam giới mặc khố, áo choàng và đội khăn. Cách ăn mặc phản ánh tuổi tác, vị thế và dịp sinh hoạt của mỗi người.',
                ]),
            ],
            [
                'slug' => 'nghe-det-tho-cam-trong-doi-song-van-hoa-e-de',
                'title' => 'Nghề dệt thổ cẩm trong đời sống văn hóa Ê Đê',
                'category' => 'van-hoa',
                'hero_script' => 'Văn hóa',
                'hero_main' => 'NGHỀ DỆT THỔ CẨM',
                'excerpt' => 'Nghề dệt thổ cẩm gắn với đời sống của mỗi gia đình, là niềm tự hào của phụ nữ Ê Đê.',
                'thumb' => 'pop-3.jpg',
                'banner' => 'banner-van-hoa.jpg',
                'author' => 'Mai Hoa',
                'views' => 7600,
                'date' => '2026-09-05 09:00:00',
                'content' => $this->html([
                    'Từ việc trồng bông, se sợi, nhuộm màu từ lá cây, vỏ cây đến khâu dệt trên khung cửi, mỗi công đoạn của nghề thổ cẩm đều thể hiện sự gắn bó giữa con người với thiên nhiên.',
                    'Những tấm thổ cẩm được dùng làm váy, áo, khăn đội đầu, chăn đắp, cũng là lễ vật trong các nghi lễ quan trọng. Nghề dệt vì thế trở thành cầu nối giữa đời sống thường ngày và đời sống tín ngưỡng.',
                ]),
            ],
            [
                'slug' => 'khong-gian-sinh-hoat-ben-trong-cua-nha-dai-dan-toc-e-de',
                'title' => 'Không gian sinh hoạt bên trong của nhà dài dân tộc Ê Đê',
                'category' => 'van-hoa',
                'hero_script' => 'Văn hóa',
                'hero_main' => 'KHÔNG GIAN NHÀ DÀI',
                'excerpt' => 'Bên trong nhà dài là gian khách rộng rãi, bếp lửa và những chiếc ché rượu cần – nơi diễn ra sinh hoạt chung của cả gia đình.',
                'thumb' => 'pop-4.jpg',
                'banner' => 'banner-van-hoa.jpg',
                'author' => 'Hương Lan',
                'views' => 6900,
                'date' => '2026-08-28 09:00:00',
                'content' => $this->html([
                    'Bước lên cầu thang gỗ, du khách sẽ thấy một không gian rộng mở với sàn gỗ, cột to và những ché rượu cần đặt dọc theo vách. Gian khách là nơi tiếp khách, tổ chức lễ cúng và các cuộc họp của dòng tộc.',
                    'Bếp lửa luôn được giữ ấm, là trung tâm của những buổi trò chuyện, nơi các câu chuyện sử thi (khan) được kể cho con cháu nghe suốt đêm dài.',
                ]),
            ],
            [
                'slug' => 'tai-sao-cong-chieng-tay-nguyen-duoc-cong-nhan-la-di-san-van-hoa-the-gioi',
                'title' => 'Tại sao cồng chiêng Tây Nguyên được công nhận là di sản văn hóa thế giới?',
                'category' => 'nghe-thuat',
                'hero_script' => 'Nghệ thuật',
                'hero_main' => 'CỒNG CHIÊNG',
                'excerpt' => 'Từ lễ hội đến đám cưới, từ lễ cúng đến đón khách, tiếng chiêng luôn hiện diện trong những thời khắc quan trọng của cộng đồng.',
                'thumb' => 'pop-5.jpg',
                'banner' => 'banner-cong-chieng.jpg',
                'author' => 'Trí Dũng',
                'views' => 6100,
                'date' => '2026-08-20 09:00:00',
                'content' => $this->html([
                    'Người Ê Đê tin rằng tiếng chiêng là cầu nối giữa con người và thần linh. Khi tiếng chiêng vang lên, thần linh sẽ biết đến lời cầu mong của buôn làng.',
                    'Bên cạnh ý nghĩa tâm linh, cồng chiêng còn là biểu tượng của sự giàu có, uy tín của gia đình và là tài sản quý được truyền qua nhiều đời. Vì thế, người ta gọi cồng chiêng là linh hồn của buôn làng.',
                ]),
            ],
            [
                'slug' => 'le-cung-ben-nuoc-net-dep-tin-nguong-cua-nguoi-e-de',
                'title' => 'Lễ cúng bến nước – Nét đẹp tín ngưỡng của người Ê Đê',
                'category' => 'chuong-trinh',
                'hero_script' => 'Chương trình',
                'hero_main' => 'LỄ CÚNG BẾN NƯỚC',
                'excerpt' => 'Lễ cúng bến nước thể hiện lòng biết ơn nguồn nước – nguồn sống của buôn làng – và là dịp để cộng đồng sum họp.',
                'thumb' => 'pop-6.jpg',
                'banner' => 'banner-van-hoa.jpg',
                'author' => 'Khải Đình',
                'views' => 5400,
                'date' => '2026-08-10 09:00:00',
                'content' => $this->html([
                    'Bến nước là nơi cả buôn lấy nước sinh hoạt, vì vậy lễ cúng bến nước được tổ chức long trọng vào đầu mùa khô hằng năm. Già làng thay mặt cộng đồng dâng lễ vật, cầu cho nguồn nước luôn trong lành, mùa màng tốt tươi.',
                    'Sau phần lễ là phần hội với tiếng chiêng, điệu múa xoang và rượu cần. Đây cũng là dịp để người dân dọn dẹp, tu sửa bến nước, ý thức bảo vệ nguồn nước được trao truyền qua từng thế hệ.',
                ]),
            ],
        ];
    }
}
