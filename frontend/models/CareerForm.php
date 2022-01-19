<?php

namespace frontend\models;

use Yii;
use yii\base\Model;

/**
 * ContactForm is the model behind the contact form.
 */
class CareerForm extends Model
{
    public $name;
    public $email;
    public $phone;
    public $body;
    public $cv;
    public $linkedin;
    public $verifyCode;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            // name, email, subject and body are required
            [['name', 'email', 'phone', 'body', 'cv', 'linkedin'], 'required'],
            // email has to be a valid email address
            ['email', 'email'],
            // verifyCode needs to be entered correctly
            ['verifyCode', 'captcha'],
            [['cv'], 'file', 'skipOnEmpty' => false, 'extensions' => 'pdf'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'name' => 'Your Name',
            'email' => 'Email Address',
            'phone' => 'Phone Number',
            'body' => 'Cover Message',
            'cv' => 'Your CV',
            'linkedin' => 'Your Linkedin Profile',
            'verifyCode' => 'Verification Code',
        ];
    }

    public function upload()
    {
        if ($this->validate()) {
            $this->cv->saveAs('uploads/' . $this->cv->baseName . '.' . time() . '.' . $this->cv->extension);
            return true;
        } else {
            return false;
        }
    }

    /**
     * Sends an email to the specified email address using the information collected by this model.
     *
     * @param string $email the target email address
     * @return bool whether the email was sent
     */
    public function sendEmail($email)
    {
        return Yii::$app->mailer->compose('@common/mail/career.php', ['model' => $this])
            ->setTo($email)
            ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName']])
            ->setReplyTo([$this->email => $this->name])
            ->setSubject('Message from ' . $this->name)
            ->send();
    }
}
