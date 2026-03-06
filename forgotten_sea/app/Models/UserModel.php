<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\User;

class UserModel extends Model
{
    protected $table            = 'user';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = User::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id', 'firstname', 'lastname', 'address', 'city', 'postcode' ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function getUserById($id)
    {
        return $this->db->table('user')
            ->select('id, firstname, lastname, address, city, is_admin')
            ->where('id', $id)
            ->get()
            ->getRow(0, $this->returnType);
    }

    public function getUsersAtPage($numPage, $pageSize=20)
    {
        $offset = ($numPage - 1) * $pageSize;

        return $this->db->table('user')
            ->select('id, firstname, lastname, address, city, is_admin')
            ->limit($pageSize, $offset)
            ->get()
            ->getResult($this->returnType);
    }

    public function getNumberOfUsersPages($pageSize=20)
    {
        $countOfUsers = $this->db->table('user')->countAll();
        return (int) ceil( $countOfUsers / $pageSize);
    }

    public function getUsersPageByResearch(string $text,$numPage,$pageSize=20)
    {
        $offset = ($numPage - 1) * $pageSize;

        return $this->db->table('user')
            ->select('id, firstname, lastname, address, city, is_admin')
            ->groupStart()
                ->orLike('firstname', $text)
                ->orLike('lastname', $text)
            ->groupEnd()
            ->limit($pageSize, $offset)
            ->get()
            ->getResult($this->returnType);
    }

    public function getNumberOfUsersPagesResearch(string $text,$pageSize=20)
    {
        $countOfUsers=$this->db->table('user')
            ->select('id, firstname, lastname, address, city, is_admin')
            ->groupStart()
                ->orLike('firstname', $text)
                ->orLike('lastname', $text)
            ->groupEnd()
            ->countAllResults();

            return (int) ceil( $countOfUsers / $pageSize);
    }



    public function modifyUser($id, $firstname, $lastname, $is_admin)
    {
        return $this->db->table('user')
            ->where('id', $id)
            ->update([
                'firstname' => $firstname,
                'lastname'  => $lastname,
                'is_admin'  => $is_admin
            ]);
    }

    public function addUser($firstname, $lastname, $is_admin, $password)
    {
        // Vérifier si il n'y a pas déjà une erreur afin de ne pas déranger la base de donné pour rien
        if (!isset($firstname) || strlen($firstname)<1){
            return ["msg"=>"Le prénom dois être renseigné","code"=>1];
        }
        if (!isset($lastname) || strlen($lastname)<1){
            return ["msg"=>"Le nom dois être renseigné","code"=>1];
        }
        if (!isset($password) || strlen($password)<1){
            return ["msg"=>"Le mot de passe dois être renseigné","code"=>1];
        }

        // Créer une partie de la requête qui dois fonctionner (en partant du principe que la table existe)
        $builder = $this->db->table('user');

        try {
            // Essayer d'ajouter
            $builder->insert(['firstname' => $firstname,'lastname'=>$lastname,'is_admin'=>$is_admin ?? 0,'password'=>$password,'address'=>'','city'=>'']);
            // Aucune erreur n'a été reçue
            return ["msg"=>"","code"=>0];
        } catch (\Exception $e) {
            // Il y a eu une erreur
            $error=$this->db->error();
            if (isset($error)) {
                return ["msg"=>$e->getMessage(),"code"=>$error["code"]];
            } else {
                return ["msg"=>"Une erreur inconnue est survenue","code"=>1];
            }
        }
    }

}
