<?php

namespace App\Controller;
use Doctrine\Persistence\ManagerRegistry;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ClassroomController extends AbstractController
{
    #[Route('/classroom', name: 'app_classroom')]
    public function index(): Response
    {
        return $this->render('classroom/index.html.twig', [
            'controller_name' => 'ClassroomController',
        ]);
    }
    #[Route('/addstudent', name: 'app_add_student')]
    public function addStudentToClassroom(ManagerRegistry $mr, ClassroomRepository $repo, Request $req,int $id): Response
    {
        //recuperer la classe par son id 
        $classroom=$repo->find($id);
        //cree nouvel etudiant
        $user=new User();
        $user->setClassroom($classroom);
        //cree le formulaire
        $form=$this->createForm(UserType::class,$user);
        //treiter la requete
        $form->handleRequest($req);
        if($form->isSubmitted() && $form->isValid()){
            $em=$mr->getManager();
            $em->persist($user);
            $em->flush();
            $this->addFlash('success','Student added to classroom successfully!');
            return $this->redirectToRoute('list_classroom');
        }
        return $this->render('user/add.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
