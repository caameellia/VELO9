<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "rental".
 *
 * @property int $id
 * @property int $user_id
 * @property int $bike_id
 * @property string $start_time
 * @property string $end_time
 * @property int $status_id
 *
 * @property Bike $bike
 * @property RentalStatus $status
 * @property User $user
 */
class Rental extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'rental';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'bike_id', 'start_time', 'end_time', 'status_id'], 'required'],
            [['user_id', 'bike_id', 'status_id'], 'integer'],
            [['start_time', 'end_time'], 'filter', 'filter' => function ($value) {
                if (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}(:\d{2})?$/D', $value)) {
                    $value = str_replace('T', ' ', $value);
                    return strlen($value) === 16 ? $value . ':00' : $value;
                }
                return $value;
            }],
            [['start_time', 'end_time'], 'datetime', 'format' => 'php:Y-m-d H:i:s'],
            ['end_time', 'compare', 'compareAttribute' => 'start_time', 'operator' => '>', 'type' => 'string', 'message' => 'Окончание аренды должно быть позже начала.'],
            [['bike_id'], 'exist', 'skipOnError' => true, 'targetClass' => Bike::className(), 'targetAttribute' => ['bike_id' => 'id']],
            [['status_id'], 'exist', 'skipOnError' => true, 'targetClass' => RentalStatus::className(), 'targetAttribute' => ['status_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Пользователь',
            'bike_id' => 'Электровелосипед',
            'start_time' => 'Начало аренды',
            'end_time' => 'Окончание аренды',
            'status_id' => 'Статус аренды',
        ];
    }

    /**
     * Gets query for [[Bike]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBike()
    {
        return $this->hasOne(Bike::className(), ['id' => 'bike_id']);
    }

    /**
     * Gets query for [[Status]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStatus()
    {
        return $this->hasOne(RentalStatus::className(), ['id' => 'status_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }
}
