<?php

namespace App\Controller;
use App\Entity\User;
use Doctrine\Persistence\ManagerRegistry;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use App\Form\UserType;
use Symfony\Component\Routing\Attribute\Route;

final class UserController extends AbstractController
{
    #[Route('/user1', name: 'app_user1')]
    public function index(): Response
    {
        return $this->render('user/index.html.twig', [
            'controller_name' => 'UserController',
        ]);
    }
    #[Route('/alluser', name: 'app_all_user')]
    public function user(UserRepository $repo): Response
   
    {//injection des dependences dans le parametre(injecter user repositry)

        //2 appel de la methode findall
        $user=$repo->findAll();
        return $this->render('user/list.html.twig', [
             //3 Passer les donnees a la vue 
            'u' => $user,
        ]);
    }
    #[Route('/addUser', name: 'app_add_user')]
    public function addUser(ManagerRegistry $mr, Request $req): Response
    {//1 cree une instance de user
        $user= new User();
        //2- creation de formulaire
        $form=$this->createForm(UserType::class,$user);
        //3- traiter la requete et recuperer les données
        $form->handleRequest($req);
        // tester si la formulaire est soumise
        if($form->isSubmitted()){
            //4 appeler le manager
            $em=$mr->getManager();
            //5appler methode persist (informer symfony qu'on veut enregistrer cette instance)
            $em- persist($user);
            //6appler methode flush(executer enregistrement)
            $em->flush();
            return $this->redirectToRoute('app_all_user');
        }
        return $this->render('user/add.html.twig',['formUser' =>$form->createView(),
        ]);
        return $this->render('user/add.html.twig',['formUser' =>$form->createView(),
        ]);

    }
      #[Route('/updateUser/{id}', name: 'update_user')]
    public function updateUser(ManagerRegistry $mr, int $id, UserRepository $repo,Request $req): Response
    {//1 injecter managerregistry dans le parametre
        //1 recupere de l objet user
        $user=$repo->find($id);
        if (!$user) {
            throw $this->createNotFoundException('User not found');
        }
       //2- creation de formulaire
        $form=$this->createForm(UserType::class,$user);
        //3- traiter la requete et recuperer les données
        $form->handleRequest($req);
        // tester si la formulaire est soumise
        if($form->isSubmitted()){
        //4 appeler le manager
        $em=$mr->getManager();
        //6appler methode flush(executer enregistrement)
        $em->flush();
        return $this->redirectToRoute('app_all_user');
    }
         return $this->render('user/add.html.twig',['formUser' =>$form->createView(),
        ]);
        return $this->render('user/add.html.twig',['formUser' =>$form->createView(),
        ]);
}
    
      #[Route('/delete/{id}', name: 'delete_user')]
    public function deleteUser(ManagerRegistry $mr, int $id, UserRepository $repo): Response
    {//1 injecter managerregistry dans parametre
        //2 recupere de l objet user
        $user=$repo->find($id);
        //3 appeler le manager
        $em=$mr->getManager();
        //4appler methode remove
        $em->remove($user);
        //5appler methode flush(executer enregistrement)
        $em->flush();
        return $this->redirectToRoute('app_all_user');
    }

}

