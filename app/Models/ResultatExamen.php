<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultatExamen extends Model
{
    use HasFactory;

    // Nom de la table
    protected $table = 'resultat_examens';

    // Champs qui peuvent être remplis via create() ou fill()
    protected $fillable = [
        'candidat_id',
        'type',
        'resultat',
        'date_examen',
    ];

    // Relation avec le modèle Candidat
    public function candidat()
    {
        return $this->belongsTo(Candidat::class);
    }
}
