<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class StudentControllerController extends AbstractController
{
    #[Route('/student/controller', name: 'app_student_controller')]
    public function index(): Response
    {
        return $this->render('student_controller/index.html.twig', [
            'controller_name' => 'StudentControllerController',
        ]);
    }

    
    #[Route('/listetudiant/{var}', name: 'app_listetudiant')]
    public function liststudent($var)
    {
       return new Response("salut" .$var);
    }


#[Route('/show', name: 'app_show')]
public function show()
    {
       return $this->render("student_controller/show.template.twig");

    }
   #[Route('/goToIndex', name: 'goToIndex')]
    public function goToIndex()
    { 
        return $this->redirectToRoute(route:'app_student_controller');


    }





}
