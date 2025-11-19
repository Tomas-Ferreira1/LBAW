class Comment extends Model
{
    protected $table = 'comment'; // Forçar singular
    public $timestamps = false;
    // ...
}

Depois de corrigires o `Post.php`, atualiza a página do perfil. Já deve funcionar!