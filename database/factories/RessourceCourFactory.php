use App\Models\Cour;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class RessourceCourFactory extends Factory
{
    protected $model = RessourceCour::class;

    public function definition(): array
    {
        return [
            'cour_id' => Cour::count()>0 ? Cour::inRandomOrder()->first()?->id : Cour::factory(),
            'chemin_de_la_ressource' => $this->faker->filePath(),
            'lien_drive_de_la_ressource' => $this->faker->url(),
            'type_de_la_ressource' => $this->faker->randomElement(['video', 'pdf', 'image']),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
