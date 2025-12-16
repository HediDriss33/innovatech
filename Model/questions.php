<?php
class Question {

    private $id_question;
    private $question;
    private $odd;

    public function __construct($id_question, $question, $odd) {
        $this->id_question = $id_question;
        $this->question = $question;
        $this->odd = $odd;
    }

    public function getIdQuestion() {
        return $this->id_question;
    }

    public function getQuestion() {
        return $this->question;
    }

    public function getOdd() {
        return $this->odd;
    }

    public function show() {
        echo "<table border='1'>";
        echo "<tr><td>ID Question : {$this->id_question}</td></tr>";
        echo "<tr><td>Question : {$this->question}</td></tr>";
        echo "<tr><td>ODD : {$this->odd}</td></tr>";
        echo "</table>";
    }
}
?>