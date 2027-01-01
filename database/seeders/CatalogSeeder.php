<?php

declare(strict_types=1);

namespace Database\Seeders;

use Domain\Shared\Actions\AttachImages;
use Domain\Shared\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

/**
 * The shop's real menu, at its website's prices, with stock photos from `demo/images/` standing in
 * for the shop's own. Run it once, on an empty catalog.
 */
class CatalogSeeder extends Seeder
{
	/** Name => [description, cents]. Every focaccia is sold in these sizes. */
	private const array FOCACCIA_SIZES = [
		'Regular'    => ['Serves 4–6', 700],
		'Large'      => ['Serves 8–12', 1650],
		'Full sheet' => ['Serves 16–24', 3300],
	];

	private const string FRUIT_PRESERVES = 'Apricot, blueberry, cherry, raspberry, strawberry or sweet orange';

	/** Category name => its introduction on the menu. */
	private const array INTRODUCTIONS = [
		'Focaccia'        => 'Roman-style: thin and golden, crisp outside and airy inside, baked with plenty of extra-virgin olive oil.',
		'Bomboloni'       => 'Soft Italian doughnuts, dusted with sugar and filled to order.',
		'Italian Muffins' => 'Light and fluffy like panettone, with a hint of citrus.',
	];

	/** Product name => its photo in `demo/images/`. */
	private const array PHOTOS = [
		'Romana Focaccia'                         => 'romana-focaccia.jpg',
		'Rosemary Focaccia'                       => 'rosemary-focaccia.jpg',
		'Mixed Herbs Focaccia'                    => 'mixed-herbs-focaccia.jpg',
		'Margherita Focaccia'                     => 'margherita-focaccia.jpg',
		'Focaccia alla Barese'                    => 'focaccia-alla-barese.jpg',
		'Caramelized Onion & Mozzarella Focaccia' => 'caramelized-onion-mozzarella-focaccia.jpg',
		'Plain Bomboloni'                         => 'plain-bomboloni.jpg',
		'Bright Fruit Preserves Bomboloni'        => 'bright-fruit-preserves-bomboloni.jpg',
		'Orange-Flavored Italian Muffin'          => 'orange-flavored-italian-muffin.jpg',
		'Choco Chips Italian Muffin'              => 'choco-chips-italian-muffin.jpg',
		'Antipasto Board'                         => 'antipasto-board.jpg',
	];

	public function run(): void
	{
		DB::transaction(function (): void {
			// In menu order: each category is positioned after the one before it.
			collect([
				'Focaccia'        => $this->focaccia(),
				'Antipasto'       => $this->antipasto(),
				'Bomboloni'       => $this->bomboloni(),
				'Italian Muffins' => $this->italianMuffins(),
				'Croissants'      => [],
			])->each(fn(array $products, string $name) => $this->createCategory($name, $products));
		});
	}

	/**
	 * @param array<string, array{string|null, array<string, array{string|null, int}>}> $products
	 */
	private function createCategory(string $name, array $products): void
	{
		$category = Category::create([
			'name'        => $name,
			'description' => self::INTRODUCTIONS[$name] ?? null,
			'is_active'   => true,
		]);

		collect($products)->each(function (array $details, string $name) use ($category): void {
			[$description, $variants] = $details;

			$product = $category->products()->create([
				'name'        => $name,
				'description' => $description,
				'is_active'   => true,
			]);

			if (isset(self::PHOTOS[$name])) {
				AttachImages::replace($product, $this->photo(self::PHOTOS[$name]), 'image');
			}

			collect($variants)->each(function (array $details, string $name) use ($product): void {
				[$description, $amount] = $details;

				$product->variants()
					->create(['name' => $name, 'description' => $description, 'is_active' => true])
					->prices()
					->create(['amount' => $amount, 'active' => true]);
			});
		});
	}

	private function photo(string $fileName): UploadedFile
	{
		return new UploadedFile(database_path("seeders/demo/images/{$fileName}"), $fileName);
	}

	/**
	 * @return array<string, array{string|null, array<string, array{string|null, int}>}>
	 */
	private function focaccia(): array
	{
		return collect([
			'Romana Focaccia'                                                 => 'EVOO, salt',
			'Rosemary Focaccia'                                               => 'Fresh rosemary, EVOO, salt',
			'Sage Focaccia'                                                   => 'Fresh sage, EVOO, salt',
			'Oregano Focaccia'                                                => 'Dried oregano, EVOO, salt',
			'Mixed Herbs Focaccia'                                            => 'Dried oregano, fresh rosemary and sage, EVOO, salt',
			'Rossa alla Romana Focaccia'                                      => 'Tomato sauce, chili flakes, ground black pepper, EVOO, salt',
			'Pizza alla Romana Focaccia'                                      => 'Tomato sauce, EVOO, ground black pepper, salt, mozzarella',
			'Margherita Focaccia'                                             => 'Tomato sauce, EVOO, ground black pepper, mozzarella, salt, fresh basil',
			'Three-Cheese Focaccia'                                           => 'Mozzarella, provolone, smoked gouda',
			'Focaccia alla Barese'                                            => 'Fresh tomato, mozzarella',
			'Mortadella Focaccia'                                             => 'Pistachio-free mortadella, shredded mozzarella',
			'Soppressata Focaccia'                                            => 'Soppressata, shredded mozzarella',
			'Roasted Garlic Focaccia'                                         => 'Roasted garlic, EVOO, salt',
			'Green Olives Focaccia'                                           => 'Spanish green olives, EVOO',
			'Oregano & Chili Flakes Focaccia'                                 => 'Oregano, chili flakes, ground black pepper, salt, EVOO',
			'Ham Focaccia'                                                    => 'Ham, shredded mozzarella',
			'Artichoke Hearts & Roasted Red Pepper Focaccia'                  => 'Artichoke hearts, roasted red pepper, shredded mozzarella',
			'Zucchini Focaccia'                                               => 'Zucchini, shredded mozzarella',
			// Special orders. The website lists ingredients for only two of them.
			'Escarole, Kalamata Olives, Capers & Mozzarella Focaccia'         => null,
			'Summer Squash & Mozzarella Focaccia'                             => null,
			'Bacon & Mozzarella Focaccia'                                     => null,
			'Roasted Mushroom & Mozzarella Focaccia'                          => null,
			'Sweet Italian Sausage & Mozzarella Focaccia'                     => null,
			'Sweet Italian Sausage, Roasted Red Pepper & Mozzarella Focaccia' => null,
			'Spinach & Mozzarella Focaccia'                                   => 'Spinach sautéed with garlic, ground black pepper, salt, EVOO; mozzarella',
			'Broccoli & Mozzarella Focaccia'                                  => 'Broccoli sautéed with garlic, salt, EVOO, ground black pepper, red chili flakes; mozzarella',
			'Asparagus & Mozzarella Focaccia'                                 => null,
			'Caramelized Onion & Mozzarella Focaccia'                         => null,
			'Roasted Eggplant & Mozzarella Focaccia'                          => null,
		])
			->map(fn(?string $description): array => [$description, self::FOCACCIA_SIZES])
			->all();
	}

	/**
	 * @return array<string, array{string|null, array<string, array{string|null, int}>}>
	 */
	private function bomboloni(): array
	{
		return [
			'Plain Bomboloni'                                                => $this->soldInOneForm('No filling', 300),
			'Nutella Bomboloni'                                              => $this->soldInOneForm('Chocolate-hazelnut cream', 375),
			'Sicilian Pistachio Butter Cream with Roasted Almonds Bomboloni' => $this->soldInOneForm(null, 375),
			'Fig Preserves Bomboloni'                                        => $this->soldInOneForm(null, 350),
			'Bright Fruit Preserves Bomboloni'                               => $this->soldInOneForm(self::FRUIT_PRESERVES, 350),
		];
	}

	/**
	 * @return array<string, array{string|null, array<string, array{string|null, int}>}>
	 */
	private function italianMuffins(): array
	{
		return [
			'Orange-Flavored Italian Muffin'                                      => $this->soldInOneForm('No filling', 350),
			'Lemon Drops Italian Muffin'                                          => $this->soldInOneForm('Lemon white chocolate chips', 395),
			'Choco Chips Italian Muffin'                                          => $this->soldInOneForm(null, 395),
			'Nutella Italian Muffin'                                              => $this->soldInOneForm('Chocolate-hazelnut cream', 445),
			'Sicilian Pistachio Butter Cream with Roasted Almonds Italian Muffin' => $this->soldInOneForm(null, 445),
			'Fig Preserves Italian Muffin'                                        => $this->soldInOneForm(null, 395),
			'Bright Fruit Preserves Italian Muffin'                               => $this->soldInOneForm(self::FRUIT_PRESERVES, 395),
		];
	}

	/**
	 * @return array<string, array{string|null, array<string, array{string|null, int}>}>
	 */
	private function antipasto(): array
	{
		return [
			'Antipasto Board' => [
				'Imported Italian cold cuts, roasted and marinated mixed vegetables, Italian cheeses, olives, and two regular focaccias',
				[
					'Small' => ['Serves 6–9', 3995],
					'Large' => ['Serves 10–12', 7995],
				],
			],
		];
	}

	/**
	 * @return array{string|null, array<string, array{string|null, int}>}
	 */
	private function soldInOneForm(?string $description, int $amount): array
	{
		return [$description, ['Default' => [null, $amount]]];
	}
}
