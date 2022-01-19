<?php

namespace frontend\models;

use Yii;
use yii\base\Model;
use yii\helpers\Inflector;

/**
 * ContactForm is the model behind the contact form.
 */
class CareerForm extends Model
{

    public $careerTitle;

    public $careerId;
    public $name;
    public $email;
    public $phone;
    public $body;
    public $cv;
    public $linkedin;
    public $verifyCode;

    protected $time = null;

    public function init()
    {
        parent::init();
        $this->time = date('H-i-s');
    }


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['careerTitle', 'careerId'], 'safe'],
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

    public function getFileName()
    {
        return Inflector::slug($this->name) . '-CV.' . $this->time . '.' . $this->cv->extension;
    }

    public function getPath()
    {
        $dir = Yii::getAlias('@webroot/uploads/cv/' . date('Y-m-d'));
        if (!is_dir($dir)) {
            mkdir($dir, 0777);
        }
        return $dir . DIRECTORY_SEPARATOR . $this->getFileName();
    }

    public function upload()
    {
        return $this->cv->saveAs($this->getPath());
    }

    /**
     * Sends an email to the specified email address using the information collected by this model.
     *
     * @param string $email the target email address
     * @return bool whether the email was sent
     */
    public function sendEmail($email)
    {
        $message = Yii::$app->mailer->compose('@common/mail/career.php', ['model' => $this])
            ->setTo($email)
            ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName']])
            ->setReplyTo([$this->email => $this->name])
            ->setSubject('Career / ' . $this->careerTitle . ' / ' . $this->name);
        $message->attach($this->getPath(), ['fileName' => $this->getFileName()]);
        return $message->send();
    }
}
