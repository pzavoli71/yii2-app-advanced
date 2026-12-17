<?php
namespace common\models\abilitazione;

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * This is the model class for table "Profilo".
 *

 * @property int	$id,

 * @property int	$IdProfilo,

 * @property string|null	$Cognome,

 * @property string|null	$Nome,

 * @property string|DateTime|null	$Nascita,

 * @property int	$AnnoNascita,

 */

class CookieConsent extends \common\models\BaseModel
{
	public $bool_columns = [];
	public $number_columns = ['idcookie'];
	public $date_columns = [];
	public $auto_increment_cols = [ ];
	
	public static function tableName()
    {
        return 'cookieconsent';
    }
	
    public function rules()
    {
        return [
			[['idcookie'], 'integer'],
			[['IP'],'string','max' => 40],
                        [['uuid'],'string','max' => 60],
			[['stringa'],'string','max' => 500],
        ];
    }	
	
    public function attributeLabels()
    {
        return [
	
			'idcookie' => 'id cookie',
	
			'IP' => 'Indirizzo IP',
            
			'uuid' => 'UUID',
	
			'stringa' => 'Stringa',
		
            'ultagg' => 'Ultagg',
            'utente' => 'Utente',
        ];
    }	


    /**
     * Gets query for [[user]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(\common\models\abilitazione\user::class,  ['id' => 'id']);
    }    


}

