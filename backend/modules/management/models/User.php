<?php

declare(strict_types=1);

namespace backend\modules\management\models;

use common\models\User as CommonUser;
use Yii;
use yii\helpers\ArrayHelper;

class User extends CommonUser
{
    /**
     * Новый пароль
     *
     * @var string $newPassword
     */
    public $newPassword;

    /**
     * Повтор пароля
     *
     * @var string $repeatPassword
     */
    public $repeatPassword;
    
    const SCENARIO_ADMIN_CREATE = 'adminCreate';
    const SCENARIO_ADMIN_UPDATE = 'adminUpdate';
    const SCENARIO_CONSOLE_CREATE = 'consoleCreate';
    const SCENARIO_CONSOLE_UPDATE = 'consoleUpdate';

    public function rules(): array
    {
        return ArrayHelper::merge(parent::rules(), [
            [['username', 'email'], 'required'],
            [['username', 'email'], 'unique'],
            [['email'], 'email'],
            ['status', 'default', 'value' => self::STATUS_ACTIVE, 'on' => self::SCENARIO_ADMIN_CREATE],
            ['status', 'in', 'range' => array_keys(self::getStatusesArray())],
            [['newPassword', 'repeatPassword'], 'string', 'min' => 6],
            [['newPassword', 'repeatPassword'], 'required', 'on' => self::SCENARIO_ADMIN_CREATE],
            ['repeatPassword', 'compare', 'compareAttribute' => 'newPassword', 'message' => Yii::t('app', 'Passwords do not match')],
        ]);
    }

    public function attributeLabels(): array
    {
        return ArrayHelper::merge(parent::attributeLabels(), [
            'id' => 'ID',
            'username' => Yii::t('app', 'Users Username'),
            'password_hash' => Yii::t('app', 'Users Password Hash'),
            'password_reset_token' => Yii::t('app', 'Users Password Reset Token'),
            'verification_token' => Yii::t('app', 'Users Verification Token'),
            'newPassword' => Yii::t('app', 'Users New Password'),
            'repeatPassword' => Yii::t('app', 'Users Repeat Password'),
            'email' => Yii::t('app', 'Users Email'),
            'auth_key' => Yii::t('app', 'Users Auth Key'),
            'status' => Yii::t('app', 'Users Status'),
            'created_at' => Yii::t('app', 'Users Created At'),
            'updated_at' => Yii::t('app', 'Users Updated At'),
        ]);
    }

    public function attributeHints(): array
    {
        return ArrayHelper::merge(parent::attributeHints(), [
            'id' => Yii::t('app', 'ID Hint'),
            'username' => Yii::t('app', 'Users Username Hint'),
            'password_hash' => Yii::t('app', 'Users Password Hash Hint'),
            'newPassword' => Yii::t('app', 'Users New Password Hint'),
            'repeatPassword' => Yii::t('app', 'Users Repeat Password Hint'),
            'password_reset_token' => Yii::t('app', 'Users Password Reset Token Hint'),
            'verification_token' => Yii::t('app', 'Users Verification Token Hint'),
            'email' => Yii::t('app', 'Users Email Hint'),
            'auth_key' => Yii::t('app', 'Users Auth Key Hint'),
            'status' => Yii::t('app', 'Users Status Hint'),
            'created_at' => Yii::t('app', 'Users Created At Hint'),
            'updated_at' => Yii::t('app', 'Users Updated At Hint'),
        ]);
    }

    public static function getStatusesArray(): array
    {
        return [
            static::STATUS_INACTIVE => Yii::t('app', 'Users STATUS_INACTIVE'),
            static::STATUS_ACTIVE => Yii::t('app', 'Users STATUS_ACTIVE'),
        ];
    }

    public static function getValuesCssClasses(): array
    {
        return [
            static::STATUS_INACTIVE => 'warning',
            static::STATUS_ACTIVE => 'success',
        ];
    }
    
    public function scenarios(): array
    {
        $scenarios = parent::scenarios();

        $scenarios[self::SCENARIO_ADMIN_CREATE] = ['username', 'email', 'status', 'newPassword', 'newPasswordRepeat'];

        $scenarios[self::SCENARIO_ADMIN_UPDATE] = ['username', 'email', 'status', 'newPassword', 'repeatPassword'];
        
        $scenarios[self::SCENARIO_CONSOLE_CREATE] = ['username', 'email'];
        
        $scenarios[self::SCENARIO_CONSOLE_UPDATE] = ['username', 'email'];

        return $scenarios;
    }
    
    public function beforeSave($insert): bool
    {
        $this->generateAuthKey();
        if (parent::beforeSave($insert)) {
            if (!empty($this->newPassword)) {
                $this->setPassword($this->newPassword);
            }
            return true;
        }
        return false;
    }
}