<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePagesTable extends Migration
{
    public function up()
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('image', 150)->nullable();
            $table->boolean('is_active')->default(1);
            $table->string('template')->nullable();
            $table->string('parent_id')->nullable()->default(null);
            $table->boolean('show_in_home')->default(0);
            $table->softDeletes();
            $table->timestamp('created_at')->useCurrent()->nullable();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate()->nullable();
        });
        Schema::create('page_translations', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('sub_title')->nullable();
            $table->string('slug');
            $table->longText('description')->nullable();
            $table->string('locale')->index();
            $table->foreignId('page_id')->constrained()->cascadeOnDelete();
            $table->unique(['page_id', 'locale']);
            $table->unique(['slug', 'locale']);
            $table->index(['title', 'slug'])->unique();
            $table->timestamp('created_at')->useCurrent()->nullable();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate()->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('page_translations');
        Schema::dropIfExists('pages');
    }
}
