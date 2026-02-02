<?php

namespace App\Controllers;

/** Contrôleur de la page de contact**/
class ContactController extends Controller
{
    /**page de contact affiché **/
    public function index()
    {
        // Affichage de la vue contact/index.php
        $this->render('contact/index');
    }

    /** Traitement de l'envoi du contact **/
    public function send()
    {
        /**on va verifié les champs**/
        if (!empty($this->paramPost['name']) && !empty($this->paramPost['email']) && !empty($this->paramPost['message'])) {
            /**un message de succes si le message est bien envoyé**/
            $this->render('contact/index', ['message' => 'success']);
        } else {
            /** Sinon, message d'erreur **/
            $this->render('contact/index', ['message' => 'error']);
        }
    }
}
