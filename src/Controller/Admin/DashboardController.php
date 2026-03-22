<?php

namespace App\Controller\Admin;

use App\Entity\Event;
use App\Entity\ForumReport;
use App\Entity\Member;
use App\Entity\Sponsor;
use App\Repository\EventRepository;
use App\Repository\ForumReportRepository;
use App\Repository\MemberRepository;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function __construct(
        private EventRepository $eventRepository,
        private MemberRepository $memberRepository,
        private ForumReportRepository $reportRepository,
    ) {
    }

    public function index(): Response
    {
        return $this->render('admin/index.html.twig', [
            'upcomingEvents' => $this->eventRepository->findUpcoming(),
            'numberOfUpcomingEvents' => $this->eventRepository->countUpcoming(),
            'pendingReports' => $this->reportRepository->countPending(),
            'latestMembers' => $this->memberRepository->findLatestRegistered(),
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('<img src="/logo.png" alt="Logo" style="height:32px;"> Sacrée Tech');
        // try to find another option to add logo and favicon than putting it in the public/ if it exists
    }

    public function configureAssets(): Assets
    {
        return Assets::new()
            ->addHtmlContentToHead('<link rel="icon" href="/logo.ico">')
            ->addHtmlContentToBody('
            <script>
            // need to be modified
                function waitForLogo() {
                    const logo = document.querySelector("a.logo, a.responsive-logo");
                    if (logo) {
                        logo.href = "/";
                    } else {
                        requestAnimationFrame(waitForLogo);
                    }
                }
                waitForLogo();
            </script>
        ');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::section('');
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');

        yield MenuItem::section('Manage');
        yield MenuItem::linkToCrud('Members', 'fas fa-users', Member::class);
        yield MenuItem::linkToCrud('Events', 'fas fa-calendar', Event::class);
        yield MenuItem::linkToCrud('Sponsors', 'fas fa-handshake', Sponsor::class);

        yield MenuItem::section('Moderation');
        yield MenuItem::linkToCrud('Reports', 'fas fa-flag', ForumReport::class);
    }
}
