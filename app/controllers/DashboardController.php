<?php

class DashboardController extends Controller
{
    /**
     * Show the dashboard.
     */
    public function index(): void
    {
        requireLogin();

        $projectModel = new Project();

        $projects = $projectModel->getAll();

        $data = [
            'projects' => $projects
        ];

        $this->view('dashboard/index', $data);
    }
}