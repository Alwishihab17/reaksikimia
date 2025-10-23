public function senyawas() {
    return $this->belongsToMany(
        \App\Models\Senyawa::class,
        'senyawa_unsur',
        'id_unsur',
        'id_senyawa'
    );
}
