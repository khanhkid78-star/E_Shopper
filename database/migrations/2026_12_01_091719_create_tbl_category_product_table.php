
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_category_product', function (Blueprint $table) {

        
            $table->increments('category_id');

        
            $table->string('category_product_keywords');

    
            $table->string('category_name');

            
            $table->string('slug_category_product');

        
            $table->text('category_desc');

            
            $table->integer('category_status');

            
            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_category_product');
    }
};
