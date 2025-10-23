public function unsurs() {
    return $this->belongsToMany(
        \App\Models\Unsur::class,
        'senyawa_unsur',
        'id_senyawa',
        'id_unsur'
    );
}
