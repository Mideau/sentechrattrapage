<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Contrat;
use App\Entity\Employe;
use App\Form\ContratType;
use App\Form\EmployeType;
use App\Repository\EmployeRepository;
use App\Service\IContratService;
use App\Service\IEmployeService;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/employes', name: 'app_employe_')]
class EmployeController extends AbstractController
{
    public function __construct(
        private readonly IEmployeService $employeService,
        private readonly IContratService $contratService,
        // repo injecté direct pr le paginator - IService peut pas renvoyer un QB
        private readonly EmployeRepository $employeRepository,
        private readonly PaginatorInterface $paginator,
    ) {}

    #[Route('/', name: 'index', methods: ['GET'])]
    public function index(Request $request): Response
    {
        $pagination = $this->paginator->paginate(
            $this->employeRepository->createQueryBuilderAll(),
            $request->query->getInt('page', 1),
            10
        );

        return $this->render('employe/index.html.twig', [
            'pagination' => $pagination,
        ]);
    }

    #[Route('/nouveau', name: 'create', methods: ['GET', 'POST'])]
    public function create(Request $request): Response
    {
        $employe = new Employe();
        $form    = $this->createForm(EmployeType::class, $employe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $result = $this->employeService->creerEmploye($employe);

            if ($result->success) {
                $this->addFlash('success', "L'employé a été créé avec succès.");

                return $this->redirectToRoute('app_employe_index');
            }

            $this->addFlash('error', $result->errorMessage);
        }

        return $this->render('employe/create.html.twig', ['form' => $form]);
    }

    #[Route('/{id}', name: 'details', methods: ['GET'])]
    public function details(Employe $employe): Response
    {
        $contratResult = $this->contratService->getContratActif($employe);
        $contratActif  = $contratResult->success ? $contratResult->data : null;

        return $this->render('employe/details.html.twig', [
            'employe'      => $employe,
            'contratActif' => $contratActif,
        ]);
    }

    #[Route('/{id}/modifier', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(Employe $employe, Request $request): Response
    {
        $form = $this->createForm(EmployeType::class, $employe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $result = $this->employeService->modifierEmploye($employe);

            if ($result->success) {
                $this->addFlash('success', 'Les informations ont été mises à jour.');

                return $this->redirectToRoute('app_employe_details', ['id' => $employe->getId()]);
            }

            $this->addFlash('error', $result->errorMessage);
        }

        return $this->render('employe/edit.html.twig', [
            'form'    => $form,
            'employe' => $employe,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'delete', methods: ['GET', 'POST'])]
    public function delete(Employe $employe, Request $request): Response
    {
        if ($request->isMethod('POST')) {
            $result = $this->employeService->supprimerEmploye($employe);

            if ($result->success) {
                $this->addFlash('success', "L'employé a été supprimé.");
            } else {
                $this->addFlash('error', $result->errorMessage);
            }

            return $this->redirectToRoute('app_employe_index');
        }

        return $this->render('employe/delete.html.twig', ['employe' => $employe]);
    }

    #[Route('/{id}/contrat/ajouter', name: 'ajouter_contrat', methods: ['GET', 'POST'])]
    public function ajouterContrat(Employe $employe, Request $request): Response
    {
        $contrat = new Contrat();
        $form    = $this->createForm(ContratType::class, $contrat);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $result = $this->employeService->ajouterContrat($employe, $contrat);

            if ($result->success) {
                $this->addFlash('success', 'Le contrat a été ajouté avec succès.');

                return $this->redirectToRoute('app_employe_details', ['id' => $employe->getId()]);
            }

            $this->addFlash('error', $result->errorMessage);
        }

        return $this->render('employe/ajouter_contrat.html.twig', [
            'form'    => $form,
            'employe' => $employe,
        ]);
    }
}
