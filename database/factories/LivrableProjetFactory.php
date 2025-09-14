use App\Models\Projet;
use App\Models\TypeLivrableEntrepreneur;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class LivrableProjetFactory extends Factory
{
    protected $model = LivrableProjet::class;

    public function definition(): array
    {
        return [
            'projet_id' => Projet::factory(),
            'type_livrable_entrepreneur_id' => TypeLivrableEntrepreneur::factory(),
            'titre_livrable' => $this->faker->sentence(),
            'chemin_livrable' => $this->faker->filePath(),
            'text_du_lien' => $this->faker->word(),
            'lien_drive' => $this->faker->url(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
