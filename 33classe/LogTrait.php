<?php

trait LogTrait {

    public function registrar($msg) {
        echo "[LOG]: " . $msg;
    }

}