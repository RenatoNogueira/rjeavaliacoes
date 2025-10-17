<?php

class DeleteController extends Controller
{
    public function index()
    {
        $this->view('delete/index', [
            'title' => 'Ajustar Layout'
        ]);
    }
}