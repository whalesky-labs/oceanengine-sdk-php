# JuLiangLocalPush 巨量本地推 API 结构

> 账号服务、数据报表、素材管理、工具 API 请移步对应的独立文档。
> 调用格式：`$client->JuLiangLocalPush()->{子模块}[->{子模块}]->{方法}()`

## LocalPushAds 本地推投放能力

### ProjectManagement 项目管理模块

| 方法名称                  | 调用方法                                      |
| ------------------------- | --------------------------------------------- |
| 获取本地推创编可用抖音号  | ProjectManagement->LocalAwemeAuthorizedGet()  |
| 查询本地推创编可用人群包  | ProjectManagement->LocalCustomAudienceGet()   |
| 根据多门店 ID 拉取门店 ID | ProjectManagement->LocalMultiPoiIdPoiIdsGet() |
| 获取可投门店列表          | ProjectManagement->LocalPoiGet()              |
| 获取可投商品列表          | ProjectManagement->LocalProductGet()          |
| 创建项目                  | ProjectManagement->LocalProjectCreate()       |
| 获取项目详情              | ProjectManagement->LocalProjectDetail()       |
| 获取项目列表              | ProjectManagement->LocalProjectList()         |
| 批量更新项目状态          | ProjectManagement->LocalProjectStatusUpdate() |
| 更新项目                  | ProjectManagement->LocalProjectUpdate()       |
| [获取私信接待抖音号](https://open.oceanengine.com/labels/37/docs/1848483292162059) | LocalPushAds->ProjectManagement->LocalConsultAwameListGet() |
| [查询营销页详情](https://open.oceanengine.com/labels/37/docs/1848482831406092) | LocalPushAds->ProjectManagement->LocalMarketPageGet() |
| [获取可用营销页列表](https://open.oceanengine.com/labels/37/docs/1848482084888708) | LocalPushAds->ProjectManagement->LocalMarketPageListGet() |
| [删除项目](https://open.oceanengine.com/labels/37/docs/1866308320649799) | LocalPushAds->ProjectManagement->LocalProjectDelete() |
| [列表批量更新项目投放时段](https://open.oceanengine.com/labels/37/docs/1848483664605003) | LocalPushAds->ProjectManagement->LocalProjectWeekScheduleUpdate() |
| [获取可用留资组件详情](https://open.oceanengine.com/labels/37/docs/1848481896981834) | LocalPushAds->ProjectManagement->LocalToolPackDetail() |
| [获取可用留资组件列表](https://open.oceanengine.com/labels/37/docs/1848481263218688) | LocalPushAds->ProjectManagement->LocalToolPackListGet() |
| [获取项目下素材（新版）](https://open.oceanengine.com/labels/37/docs/1872559916484608) | LocalPushAds->ProjectManagement->LocalOcMaterialGet() |
| [新版-创建项目](https://open.oceanengine.com/labels/37/docs/1881349503464536) | LocalPushAds->ProjectManagement->LocalOcProjectCreate() |
| [获取标准投放项目详情](https://open.oceanengine.com/labels/37/docs/1872563621154816) | LocalPushAds->ProjectManagement->LocalOcProjectGet() |
| [获取标准投放项目列表（新版）](https://open.oceanengine.com/labels/37/docs/1872561465118212) | LocalPushAds->ProjectManagement->LocalOcProjectList() |
| [新版-更新项目](https://open.oceanengine.com/labels/37/docs/1881101948738568) | LocalPushAds->ProjectManagement->LocalOcProjectUpdate() |

### AdsManagement 广告管理模块

| 方法名称                      | 调用方法                                    |
| ----------------------------- | ------------------------------------------- |
| 根据门店 ID 查询门店下商品 ID | AdsManagement->LocalProductGetByPoiids()    |
| 创建广告                      | AdsManagement->LocalPromotionCreate()       |
| 获取广告详情                  | AdsManagement->LocalPromotionDetail()       |
| 获取广告列表                  | AdsManagement->LocalPromotionStatusUpdate() |
| 批量更新广告状态              | AdsManagement->getProjectList()             |
| 更新广告                      | AdsManagement->LocalPromotionUpdate()       |
| [获取单元成本保障状态](https://open.oceanengine.com/labels/37/docs/1866308600274000) | LocalPushAds->AdsManagement->LocalPromotionCostProtectStatusGet() |
| [删除单元](https://open.oceanengine.com/labels/37/docs/1866307400506627) | LocalPushAds->AdsManagement->LocalPromotionDelete() |
| [批量获取广告审核建议](https://open.oceanengine.com/labels/37/docs/1848484376642649) | LocalPushAds->AdsManagement->LocalPromotionRejectReasonGet() |

## LocalPushReports 本地推数据报表

| 方法名称               | 调用方法                                    |
| ---------------------- | ------------------------------------------- |
| 查询账户数据           | LocalPushReports->LocalReportAccountGet()   |
| 获取本地推受众分析数据 | LocalPushReports->LocalReportAudienceGet()  |
| 获取素材数据           | LocalPushReports->LocalReportMaterialGet()  |
| 获取项目数据           | LocalPushReports->LocalReportProjectGet()   |
| 获取广告数据           | LocalPushReports->LocalReportPromotionGet() |

## LocalPushMaterials 本地推素材管理

| 方法名称                   | 调用方法                                           |
| -------------------------- | -------------------------------------------------- |
| 异步上传本地推视频         | LocalPushMaterials->LocalFileUploadTaskCreate()    |
| 获取抖音主页视频           | LocalPushMaterials->LocalFileVideoAwemeGet()       |
| 获取素材库视频             | LocalPushMaterials->LocalFileVideoGet()            |
| 上传视频                   | LocalPushMaterials->LocalFileVideoUpload()         |
| 查询异步上传本地推视频结果 | LocalPushMaterials->LocalFileVideoUploadTaskList() |
| [上传图文素材](https://open.oceanengine.com/labels/37/docs/1881480225749203) | LocalPushMaterials->LocalCarouselUpdate() |
| [获取图文素材](https://open.oceanengine.com/labels/37/docs/1849312906748032) | LocalPushMaterials->LocalFileCarouselList() |
| [获取图片素材](https://open.oceanengine.com/labels/37/docs/1881480222378008) | LocalPushMaterials->LocalImageGet() |
| [上传图片素材](https://open.oceanengine.com/labels/37/docs/1851654919296067) | LocalPushMaterials->LocalImageUpload() |

## LocalPushLeads 本地推线索管理

| 方法名称           | 调用方法                                |
| ------------------ | --------------------------------------- |
| 本地推线索回传     | LocalPushLeads->ToolsClueLifeCallback() |
| 获取本地推线索列表 | LocalPushLeads->ToolsClueLifeGet()      |

## LocalPushAds / AccountBudget 本地推账户预算

| 方法名称 | 调用方法 | 请求方式 |
| -------- | -------- | -------- |
| [获取账户日预算](https://open.oceanengine.com/labels/37/docs/1848476262968665) | LocalPushAds->AccountBudget->LocalAdvertiserBudgetGet() | GET |
| [更新账户日预算](https://open.oceanengine.com/labels/37/docs/1866308787374080) | LocalPushAds->AccountBudget->LocalBudgetUpdate() | POST |

`LocalPushMaterials->LocalImageUpload()` 使用 `multipart/form-data`，本地图片通过 `image_file => new \CURLFile($imagePath)` 传入。其余字段按官方文档通过 `setParams()` 透传。
