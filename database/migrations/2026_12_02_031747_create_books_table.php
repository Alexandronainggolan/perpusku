public function up(): void
{
    Schema::create('books', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->string('title');
        $table->string('author');
        $table->unsignedSmallInteger('year')->nullable();
        $table->enum('status', ['ingin_dibaca', 'sedang_dibaca', 'selesai'])->default('ingin_dibaca');
        $table->text('notes')->nullable();
        $table->timestamps();
    });
}