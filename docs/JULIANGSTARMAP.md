# JuLiangStarMap 巨量星图 API 结构

> 调用格式：`$client->JuLiangStarMap()->{子模块}->{方法}()`

## MassiveStarMap 巨量星图

| 方法名称                         | 调用方法                                             |
| -------------------------------- | ---------------------------------------------------- |
| 获取星广联投(星图版)任务列表     | MassiveStarMap->StarStarAdUniteTaskList()           |
| 获取星广联投(星图版)视频维度数据 | MassiveStarMap->StarStarAdUniteTaskItemList()       |
| 获取星广联投(星图版)任务详情     | MassiveStarMap->StarStarAdUniteTaskDetail()         |
| 获取订单投后分析报表             | MassiveStarMap->StarReportOrderOverviewGet()        |
| 获取任务下累计可查询的数据指标   | MassiveStarMap->StarReportDataTopicConfig()         |
| 获取投后数据主题累计数据         | MassiveStarMap->StarReportCustomDataTopicReport()   |
| 获取投后每日趋势数据（短视频）   | MassiveStarMap->StarReportCustomDataTopicDailyReport() |
| 获取星图客户任务订单列表         | MassiveStarMap->StarDemandOrderList()               |
| 获取星图订单投后线索             | MassiveStarMap->StarClueGet()                       |
| 获取星图需求列表                 | MassiveStarMap->StarDemandList()                    |
| 获取星图订单用户分布报表         | MassiveStarMap->StarReportOrderUserDistributionGet() |
| [查询助推组标签定向的选项值](https://open.oceanengine.com/labels/13/docs/1851090583270855) | MassiveStarMap->StarVasGetBoostGroupOptions() |

## MassiveStarMap / WorkspaceUpgrade 工作台星广联投任务管理

| 方法名称 | 调用方法 | 请求方式 |
| -------- | -------- | -------- |
| [获取升级版巨量引擎工作台账户星广联投任务详情](https://open.oceanengine.com/labels/7/docs/1868938328849803) | MassiveStarMap->WorkspaceUpgrade->ToolsEbpStarTaskGet() | GET |
| [获取升级版巨量引擎工作台账户星广联投任务列表](https://open.oceanengine.com/labels/7/docs/1868949066560512) | MassiveStarMap->WorkspaceUpgrade->ToolsEbpStarTaskList() | GET |
| [获取升级版巨量引擎工作台账户星广联投任务已投稿达人信息](https://open.oceanengine.com/labels/7/docs/1868950079138956) | MassiveStarMap->WorkspaceUpgrade->ToolsEbpStarTaskTaskAuthorGet() | GET |
| [获取升级版工作台星广联投任务下达人视频信息](https://open.oceanengine.com/labels/7/docs/1868950499329672) | MassiveStarMap->WorkspaceUpgrade->ToolsEbpStarTaskTaskAuthorVedioGet() | GET |
| [获取升级版巨量引擎工作台账户星广联投视频数据](https://open.oceanengine.com/labels/7/docs/1868950518957124) | MassiveStarMap->WorkspaceUpgrade->ToolsEbpStarTaskTaskVideoDataGet() | GET |
