    <?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration
    {
        public function up(): void
        {
            Schema::table('incomes', function (Blueprint $table) {
                // Hapus foreign key constraint terlebih dahulu
                $table->dropForeign(['category_id']);
                // Hapus kolomnya
                $table->dropColumn('category_id');
            });
        }

        public function down(): void
        {
            Schema::table('incomes', function (Blueprint $table) {
                // Jika rollback, tambahkan kembali kolomnya
                $table->foreignId('category_id')->nullable()->after('id')->constrained()->onDelete('set null');
            });
        }
    };
    