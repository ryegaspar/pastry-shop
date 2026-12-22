<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	public function up(): void
	{
		Schema::create('prices', function (Blueprint $table): void {
			$table->id();
			$table->foreignId('variant_id')->constrained()->cascadeOnDelete();
			$table->unsignedInteger('amount')->comment('In cents');
			$table->string('description')->nullable();
			$table->boolean('active')->default(false);

			/*
			 * A variant has at most one active price. This holds the variant id only while the price is
			 * active, and nulls are distinct in a unique index, so any number of inactive prices fit
			 * beside the active one. Invisible, so `select *` and `replicate()` never carry it back
			 * into an insert.
			 */
			$table->unsignedBigInteger('active_variant_id')
				->nullable()
				->virtualAs('case when active then variant_id end')
				->invisible()
				->unique();

			$table->timestamps();
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('prices');
	}
};
