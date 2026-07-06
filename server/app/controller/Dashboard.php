<?php
declare(strict_types=1);

namespace app\controller;

use app\service\DashboardService;
use think\Response;

/**
 * 数据看板
 */
class Dashboard extends BaseController
{
    protected DashboardService $dashboardService;

    public function __construct(\think\App $app, DashboardService $dashboardService)
    {
        parent::__construct($app);
        $this->dashboardService = $dashboardService;
    }

    /**
     * 综合看板数据
     */
    public function overview(): Response
    {
        return $this->success($this->dashboardService->getOverview());
    }
}
