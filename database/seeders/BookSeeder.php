<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get categories
        $categories = Category::all();
        $childrenCategory = $categories->where('name', 'Thiếu nhi')->first();
        $scienceCategory = $categories->where('name', 'Khoa học')->first();
        $literatureCategory = $categories->where('name', 'Văn học')->first();
        $businessCategory = $categories->where('name', 'Kinh doanh')->first();
        $historyCategory = $categories->where('name', 'Lịch sử')->first();

        // Create books with appropriate images
        $books = [
            [
                'title' => 'Dế Mèn phiêu lưu ký',
                'author' => 'Tô Hoài',
                'description' => 'Truyện kể về cuộc phiêu lưu của chú Dế Mèn và những bài học về tình bạn, lòng dũng cảm.',
                'publisher' => 'NXB Kim Đồng',
                'isbn' => '978-604-2-12345-6',
                'published_date' => '1941-01-01',
                'price' => 467448,
                'quantity' => 50,
                'category_id' => $childrenCategory ? $childrenCategory->id : 1,
                'image' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=400&q=80'
            ],
            [
                'title' => 'Lược sử thời gian (Tập 3)',
                'author' => 'Stephen Hawking',
                'description' => 'Cuốn sách khoa học nổi tiếng về vũ trụ, thời gian và những bí ẩn của vũ trụ.',
                'publisher' => 'NXB Khoa học và Kỹ thuật',
                'isbn' => '978-604-2-12346-7',
                'published_date' => '1988-01-01',
                'price' => 87962,
                'quantity' => 30,
                'category_id' => $scienceCategory ? $scienceCategory->id : 2,
                'image' => 'https://images.unsplash.com/photo-1457369804613-52c61a468e7d?auto=format&fit=crop&w=400&q=80'
            ],
            [
                'title' => 'Sinh học phân tử (Tập 4)',
                'author' => 'Lawrence Krauss',
                'description' => 'Giáo trình về sinh học phân tử, nghiên cứu về DNA, RNA và các quá trình sinh học cơ bản.',
                'publisher' => 'NXB Y học',
                'isbn' => '978-604-2-12347-8',
                'published_date' => '2015-01-01',
                'price' => 345988,
                'quantity' => 25,
                'category_id' => $scienceCategory ? $scienceCategory->id : 2,
                'image' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?auto=format&fit=crop&w=400&q=80'
            ],
            [
                'title' => 'Truyện Kiều',
                'author' => 'Nguyễn Du',
                'description' => 'Tác phẩm văn học kinh điển của Việt Nam, kể về cuộc đời của nàng Kiều.',
                'publisher' => 'NXB Văn học',
                'isbn' => '978-604-2-12348-9',
                'published_date' => '1820-01-01',
                'price' => 125000,
                'quantity' => 40,
                'category_id' => $literatureCategory ? $literatureCategory->id : 3,
                'image' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=400&q=80'
            ],
            [
                'title' => 'Nhật ký trong tù',
                'author' => 'Hồ Chí Minh',
                'description' => 'Tập thơ được viết trong thời gian Bác bị giam cầm tại nhà tù Trung Quốc.',
                'publisher' => 'NXB Chính trị Quốc gia',
                'isbn' => '978-604-2-12349-0',
                'published_date' => '1942-01-01',
                'price' => 89000,
                'quantity' => 35,
                'category_id' => $literatureCategory ? $literatureCategory->id : 3,
                'image' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=400&q=80'
            ],
            [
                'title' => 'Số đỏ',
                'author' => 'Vũ Trọng Phụng',
                'description' => 'Tiểu thuyết phê phán xã hội Việt Nam đầu thế kỷ 20.',
                'publisher' => 'NXB Văn học',
                'isbn' => '978-604-2-12350-1',
                'published_date' => '1936-01-01',
                'price' => 156000,
                'quantity' => 28,
                'category_id' => $literatureCategory ? $literatureCategory->id : 3,
                'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80'
            ],
            [
                'title' => 'Tắt đèn',
                'author' => 'Ngô Tất Tố',
                'description' => 'Tiểu thuyết về cuộc sống của người nông dân Việt Nam dưới ách thống trị của thực dân Pháp.',
                'publisher' => 'NXB Văn học',
                'isbn' => '978-604-2-12351-2',
                'published_date' => '1939-01-01',
                'price' => 134000,
                'quantity' => 32,
                'category_id' => $literatureCategory ? $literatureCategory->id : 3,
                'image' => 'https://images.unsplash.com/photo-1513475382585-d06e58bcb0e0?auto=format&fit=crop&w=400&q=80'
            ],
            [
                'title' => 'Vũ trụ trong lòng bàn tay',
                'author' => 'Neil deGrasse Tyson',
                'description' => 'Cuốn sách về vũ trụ học và những khám phá mới nhất về không gian.',
                'publisher' => 'NXB Khoa học và Kỹ thuật',
                'isbn' => '978-604-2-12352-3',
                'published_date' => '2017-01-01',
                'price' => 298000,
                'quantity' => 20,
                'category_id' => $scienceCategory ? $scienceCategory->id : 2,
                'image' => 'https://images.unsplash.com/photo-1462331940025-496dfbfc7564?auto=format&fit=crop&w=400&q=80'
            ],
            [
                'title' => 'Hóa học đại cương',
                'author' => 'Nguyễn Đình Chi',
                'description' => 'Giáo trình hóa học cơ bản cho sinh viên đại học.',
                'publisher' => 'NXB Giáo dục',
                'isbn' => '978-604-2-12353-4',
                'published_date' => '2018-01-01',
                'price' => 187000,
                'quantity' => 45,
                'category_id' => $scienceCategory ? $scienceCategory->id : 2,
                'image' => 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=400&q=80'
            ],
            [
                'title' => 'Vật lý lượng tử',
                'author' => 'Richard Feynman',
                'description' => 'Giáo trình về vật lý lượng tử và những ứng dụng trong công nghệ hiện đại.',
                'publisher' => 'NXB Khoa học và Kỹ thuật',
                'isbn' => '978-604-2-12354-5',
                'published_date' => '2019-01-01',
                'price' => 245000,
                'quantity' => 18,
                'category_id' => $scienceCategory ? $scienceCategory->id : 2,
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=400&q=80'
            ],
            [
                'title' => 'Truyện cổ tích Việt Nam',
                'author' => 'Nhiều tác giả',
                'description' => 'Tuyển tập những câu chuyện cổ tích dân gian Việt Nam.',
                'publisher' => 'NXB Kim Đồng',
                'isbn' => '978-604-2-12355-6',
                'published_date' => '2020-01-01',
                'price' => 89000,
                'quantity' => 60,
                'category_id' => $childrenCategory ? $childrenCategory->id : 1,
                'image' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=400&q=80'
            ],
            [
                'title' => 'Marketing căn bản',
                'author' => 'Philip Kotler',
                'description' => 'Giáo trình marketing cơ bản cho sinh viên kinh tế.',
                'publisher' => 'NXB Kinh tế',
                'isbn' => '978-604-2-12356-7',
                'published_date' => '2016-01-01',
                'price' => 198000,
                'quantity' => 38,
                'category_id' => $businessCategory ? $businessCategory->id : 4,
                'image' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=400&q=80'
            ],
            [
                'title' => 'Lịch sử Việt Nam',
                'author' => 'Trần Trọng Kim',
                'description' => 'Bộ sách lịch sử Việt Nam từ thời dựng nước đến hiện đại.',
                'publisher' => 'NXB Văn hóa',
                'isbn' => '978-604-2-12357-8',
                'published_date' => '2015-01-01',
                'price' => 267000,
                'quantity' => 25,
                'category_id' => $historyCategory ? $historyCategory->id : 5,
                'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80'
            ]
        ];

        foreach ($books as $bookData) {
            Book::create($bookData);
        }

        $this->command->info('Books seeded successfully!');
    }
}
