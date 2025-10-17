<?php

class User extends Model
{
    protected static $table = 'usuarios';
    
    protected $fillable = [
        'username', 'senha', 'nome', 'email', 'telefone', 'foto',
        'especialidade'
    ];
    
    protected $hidden = ['senha'];

    public function authenticate($password)
    {
        return password_verify($password, $this->senha);
    }

    public function setPassword($password)
    {
        $this->senha = password_hash($password, PASSWORD_DEFAULT);
    }

    public static function findByUsername($username)
    {
        static::initDb();
        $query = "SELECT * FROM " . static::$table . " WHERE username = :username";
        $stmt = static::$db->prepare($query);
        $stmt->bindValue(':username', $username);
        $result = $stmt->execute();
        $data = $result->fetchArray(SQLITE3_ASSOC);
        
        return $data ? new static($data) : null;
    }

    public static function findByUser($userId)
    {
        return static::find($userId);
    }

    public function clients()
    {
        return Client::whereUserId($this->id);
    }

    public function evaluations()
    {
        return Evaluation::whereUserId($this->id);
    }

    public function appointments()
    {
        return Appointment::whereUserId($this->id);
    }

    // getAge() method removed - data_nascimento column doesn't exist in database

    public function getProfilePhoto()
    {
        return $this->foto ? imageUrl($this->foto) : null;
    }
}