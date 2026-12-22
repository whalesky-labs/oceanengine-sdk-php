# Account 账号服务 API 结构

> 该接口千川&广告&本地推&星图通用。
> 调用格式：`$client->Account()->{子模块}->{方法}()`

## AccountInfo 账户信息

| 方法名称                 | 调用方法                                  | 支持平台                       |
| ------------------------ | ----------------------------------------- | ------------------------------ |
| 获取千川广告账户全量信息 | AccountInfo->AdvertiserInfo()             | 巨量广告、巨量千川、巨量本地推 |
| 获取千川广告账户基础信息 | AccountInfo->AdvertiserPublicInfo()       | 巨量千川                       |
| 广告主账户信息查询       | AccountInfo->AgentAdvertiserInfoQuery()   | 巨量千川、巨量广告、巨量本地推 |
| 获取千川账户类型         | AccountInfo->QianchuanAdvertiserTypeGet() | 巨量千川                       |
| 获取店铺账户信息         | AccountInfo->QianchuanShopGet()           | 巨量千川                       |
| 获取授权时登录用户信息   | AccountInfo->UserInfo()                   | 巨量千川                       |

## AccountRel 账户关系

| 方法名称                             | 调用方法                                    | 支持平台 |
| ------------------------------------ | ------------------------------------------- | -------- |
| 获取已授权的账户（店铺/代理商/组织） | AccountRel->Oauth2AdvertiserGet()           | 巨量千川 |
| 获取千川账户下抖音号授权列表         | AccountRel->QianChuanAwemeAuthListGet()     | 巨量千川 |
| 获取千川账户下可投广抖音号           | AccountRel->QianChuanAwemeAuthorizedGet()   | 巨量千川 |
| 获取店铺账户关联的广告账户列表       | AccountRel->QianChuanShopAdvertiserList()   | 巨量千川 |
| 广告主添加抖音号                     | AccountRel->QianChuanToolsAwemeAuth()       | 巨量千川 |
| 店铺新客定向授权                     | AccountRel->QianChuanToolsShopAuth()        | 巨量千川 |
| 全域授权初始化                       | AccountRel->QianChuanUniPromotionAuthInit() | 巨量千川 |
| [获取APP Access Token](https://open.oceanengine.com/labels/7/docs/1713655428885516) | AccountRel->Oauth2AppAccessToken() | 巨量营销 |

获取应用级 Token 无需已有的 Access-Token，可通过账户关系模块调用：

```php
$tokenClient = new \OceanEngineSDK\OceanEngineClient('');
$appTokenResult = $tokenClient->Account()->AccountRel->Oauth2AppAccessToken()
    ->setParams(['app_id' => $appId, 'secret' => $appSecret])
    ->send()
    ->getJsonBody();
```

该接口使用官方指定的 `https://open.oceanengine.com/open_api/oauth2/app_access_token/` 地址，不发送 Token 请求头。取得应用级 Token 后，可用于 `Tools()->QueryTool->ToolsInactiveAdvertiserList()`。

## AdQualification 广告主信息与资质管理

| 方法名称                  | 调用方法                                                 | 支持平台             |
| ------------------------- | -------------------------------------------------------- | -------------------- |
| 获取星图账户信息          | AdQualification->AdvertiserAvatarGet()                   | 巨量广告             |
| 更新广告主账户头像        | AdQualification->AdvertiserAvatarSubmit()                | 巨量广告             |
| 获取广告主账户头像 ID     | AdQualification->AdvertiserAvatarUpload()                | 巨量广告             |
| 获取推广产品资质规则配置  | AdQualification->AdvertiserDeliveryPkgConfig()           | 巨量广告             |
| 批量删除推广产品资质      | AdQualification->AdvertiserDeliveryPkgDelete()           | 巨量广告             |
| 获取推广产品资质          | AdQualification->AdvertiserDeliveryPkgGet()              | 巨量广告             |
| 上传/更新推广产品资质     | AdQualification->AdvertiserDeliveryPkgSubmit()           | 巨量广告             |
| 批量删除投放资质          | AdQualification->AdvertiserDeliveryQualificationDelete() | 巨量广告             |
| 获取投放资质（新版）      | AdQualification->AdvertiserDeliveryQualificationList()   | 巨量广告             |
| 上传/更新投放资质（新版） | AdQualification->AdvertiserDeliveryQualificationSubmit() | 巨量广告             |
| 获取广告主公开信息        | AdQualification->AdvertiserPublicInfoGet()               | 巨量广告、巨量本地推 |
| 上传投放资质（旧版）      | AdQualification->AdvertiserQualificationCreateV2()       | 巨量广告             |
| 获取主体资质（新版）      | AdQualification->AdvertiserQualificationGet()            | 巨量广告             |
| 获取投放资质（旧版）      | AdQualification->AdvertiserQualificationSelectV2()       | 巨量广告             |
| 上传主体资质（新版）      | AdQualification->AdvertiserQualificationSubmit()         | 巨量广告             |
| 上传资质图片              | AdQualification->FileImageAdvertiser()                   | 巨量广告             |
| 获取星图账户信息          | AdQualification->StarInfo()                              | 巨量星图             |
| [投放账户批量注销申请](https://open.oceanengine.com/labels/7/docs/1880454521265552) | AdQualification->AdvertiserDelete() | 巨量营销 |
| [投放账户注销前置校验接口](https://open.oceanengine.com/labels/7/docs/1879573613339780) | AdQualification->AdvertiserDisableCheckGet() | 巨量营销 |
| [查询账户注销申请的批次信息](https://open.oceanengine.com/labels/7/docs/1884883272266955) | AdQualification->AdvertiserCancelBatchList() | 巨量营销 |
| [查询账户注销详情](https://open.oceanengine.com/labels/7/docs/1884883700565385) | AdQualification->AdvertiserCancelDetailList() | 巨量营销 |
| [提交闲置账户恢复申请](https://open.oceanengine.com/labels/7/docs/1884884490834392) | AdQualification->AdvertiserBatchApplyRecoveryCreate() | 巨量营销 |
| [获取投放资质](https://open.oceanengine.com/labels/37/docs/1848479321495563) | AdQualification->LocalDeliveryQualificationList() | 巨量本地推 |
| [获取主体资质](https://open.oceanengine.com/labels/37/docs/1849311987038410) | AdQualification->LocalQualificationGet() | 巨量本地推 |

## Agency 代理商账户管理

| 方法名称           | 调用方法                               | 支持平台                                 |
| ------------------ | -------------------------------------- | ---------------------------------------- |
| 更新广告主所属销售 | Agency->AgentAdvAdvertiserUpdateSale() | 巨量广告                                 |
| 广告主账户复制     | Agency->AgentAdvertiserCopy()          | 巨量广告                                 |
| 代理商管理账户列表 | Agency->AgentAdvertiserSelect()        | 巨量广告、巨量千川、巨量本地推、巨量星图 |
| 更新广告主信息     | Agency->AgentAdvertiserUpdate()        | 巨量广告                                 |
| 二级代理商列表     | Agency->AgentChildAgentSelect()        | 巨量广告、巨量本地推、巨量星图           |
| 获取代理商账户信息 | Agency->AgentInfo()                    | 巨量广告、巨量千川、巨量本地推、巨量星图 |

## Finance 资金和流水管理

| 方法名称                              | 调用方法                                              | 支持平台           |
| ------------------------------------- | ----------------------------------------------------- | ------------------ |
| 获取账户余额                          | Finance->QianChuanAccountBalanceGet()                 | 巨量千川           |
| 获取财务流水信息                      | Finance->QianChuanFinanceDetailGet()                  | 巨量千川           |
| 获取账户钱包信息                      | Finance->QianChuanFinanceWalletGet()                  | 巨量千川           |
| 共享钱包-查询账户对应公司下的钱包关系 | Finance->SharedWalletAccountRelationGet()             | 巨量广告           |
| 资金共享-查询共享钱包日流水           | Finance->SharedWalletDailyStatGet()                   | 巨量广告           |
| 资金共享-共享钱包信息查询             | Finance->SharedWalletMainWalletGet()                  | 巨量广告           |
| 资金共享-查询共享钱包流水明细         | Finance->SharedWalletTransactionDetailGet()           | 巨量广告           |
| 资金共享-批量查询钱包余额             | Finance->SharedWalletWalletBalanceGet()               | 巨量广告           |
| 资金共享-查询共享钱包信息             | Finance->SharedWalletWalletInfoGet()                  | 巨量广告           |
| 资金共享-查询共享钱包关系             | Finance->SharedWalletWalletRelationGet()              | 巨量广告           |
| 批量查询账户余额                      | Finance->AccountFundGet()                             | 巨量广告、巨量星图 |
| 查询账户日流水                        | Finance->AdvertiserFundDailyStat()                    | 巨量广告、巨量星图 |
| 查询账号余额                          | Finance->AdvertiserFundGet()                          | 巨量广告           |
| 查询账号流水明细                      | Finance->AdvertiserFundTransactionGet()               | 巨量广告、巨量星图 |
| 查询代理商转账记录                    | Finance->AgentTransferTransactionRecord()             | 巨量广告、巨量星图 |
| 工作台转账-获取最大可转余额           | Finance->CgTransferCanTransferBalanceGet()            | 巨量广告           |
| 工作台转账-获取可转列表               | Finance->CgTransferCanTransferTargetList()            | 巨量广告           |
| 转账-发起转账（代理）                 | Finance->CgTransferCreateTransfer()                   | 巨量广告           |
| 转账-获取最大可转余额（代理）         | Finance->CgTransferQueryCanTransferBalance()          | 巨量广告           |
| 转账-查询账户转账余额（代理）         | Finance->CgTransferQueryTransferBalance()             | 巨量广告           |
| 转账-查询转账单信息（代理）           | Finance->CgTransferQueryTransferDetail()              | 巨量广告           |
| 工作台转账-查询账户转账余额           | Finance->CgTransferTransferBalanceGet()               | 巨量广告           |
| 工作台转账-发起转账                   | Finance->CgTransferTransferCreate()                   | 巨量广告           |
| 工作台转账-查询转账单信息             | Finance->CgTransferTransferDetailGet()                | 巨量广告           |
| 资金共享-最大可转余额查询             | Finance->CgTransferWalletTransferCanTransferBalance() | 巨量广告           |
| 资金共享-发起转账                     | Finance->CgTransferWalletTransferCreate()             | 巨量广告           |
| 资金共享-查询转账单信息               | Finance->CgTransferWalletTransferDetail()             | 巨量广告           |
| 资金共享-查询转账列表                 | Finance->CgTransferWalletTransferList()               | 巨量广告           |
| 开票-新建开票申请单（代理商版）       | Finance->CreateStatementInvoice()                     | 巨量广告           |
| 获取返货共享钱包余额                  | Finance->FundSharedWalletBalanceGet()                 | 巨量广告           |
| 排期—查询业务实体 ID                  | Finance->QueryBookingBusinessEntityIdGet()            | 巨量广告           |
| 开票-查询开票单数据（代理商版）       | Finance->QueryInvoice()                               | 巨量广告           |
| 开票-获取电子发票文件接口（代理商版） | Finance->QueryInvoiceElectronicUrl()                  | 巨量广告           |
| 查询项目信息                          | Finance->QueryProject()                               | 巨量广告           |
| 返点-查询返点核算流水                 | Finance->QueryRebateAccountingInfo()                  | 巨量广告           |
| 返点-查询返点流水                     | Finance->QueryRebateBalance()                         | 巨量广告           |
| 查询项目关联结算单信息                | Finance->QueryStatement()                             | 巨量广告           |
| [查询代理商充值记录](https://open.oceanengine.com/labels/7/docs/1836524802345028) | Finance->AgentAdvRechargeRechargeRecord() | 巨量营销 |
| [代理商充值校验](https://open.oceanengine.com/labels/7/docs/1832711147925257) | Finance->AgentChargeVerify() | 巨量营销 |
| [代理商提交授信充值](https://open.oceanengine.com/labels/7/docs/1832711098846217) | Finance->AgentCreditChargeSubmit() | 巨量营销 |
| [代理商预付充值生成汇款码](https://open.oceanengine.com/labels/7/docs/1834443692643336) | Finance->AgentPrepayChargeGenerateRemittanceCode() | 巨量营销 |
| [资金共享-获取唯一操作id](https://open.oceanengine.com/labels/7/docs/1848384417379332) | Finance->AdBillingUniqueIdGet() | 巨量营销 |
| [查询充值结果](https://open.oceanengine.com/labels/7/docs/1831879601111308) | Finance->ChargeResult() | 巨量营销 |
| [投放账户充值校验](https://open.oceanengine.com/labels/7/docs/1855639332504666) | Finance->ChargeVerifyGet() | 巨量营销 |
| [投放账户查询汇款码列表](https://open.oceanengine.com/labels/7/docs/1860068101111872) | Finance->FixRemittanceCodeListGet() | 巨量营销 |
| [投放账户对公充值](https://open.oceanengine.com/labels/7/docs/1860068027672588) | Finance->PrepayChargeGenerateFixRemiattanceCodeCreate() | 巨量营销 |
| [查询汇款码列表信息](https://open.oceanengine.com/labels/7/docs/1834443721254920) | Finance->RemittanceCodeList() | 巨量营销 |
| [资金共享-查询子钱包预算](https://open.oceanengine.com/labels/7/docs/1840959608957207) | Finance->SharedWalletBudgetGet() | 巨量营销 |
| [资金共享-设置子钱包预算](https://open.oceanengine.com/labels/7/docs/1841044638550027) | Finance->SharedWalletBudgetSubmit() | 巨量营销 |
| [资金共享-共享钱包绑定/换绑/解绑](https://open.oceanengine.com/labels/7/docs/1848121521443095) | Finance->SharedWalletSharedRelationCreate() | 巨量营销 |
| [资金共享-创建小钱包](https://open.oceanengine.com/labels/7/docs/1859153660820492) | Finance->SharedWalletSubWalletCreate() | 巨量营销 |
| [资金共享-查询ADV粒度操作记录](https://open.oceanengine.com/labels/7/docs/1848384541742468) | Finance->SharedWalletWalletAdvOperationLogGet() | 巨量营销 |
| [查询钱包粒度操作记录](https://open.oceanengine.com/labels/7/docs/1848384507795715) | Finance->SharedWalletWalletOperationLogGet() | 巨量营销 |
| [资金共享-查询子钱包盯盘规则](https://open.oceanengine.com/labels/7/docs/1840960035997696) | Finance->SharedWalletWatchRuleGet() | 巨量营销 |
| [资金共享-设置子钱包盯盘规则](https://open.oceanengine.com/labels/7/docs/1841044864825417) | Finance->SharedWalletWatchRuleSubmit() | 巨量营销 |
| [钱包充值校验](https://open.oceanengine.com/labels/7/docs/1855620253598148) | Finance->WalletChargeVerifyGet() | 巨量营销 |
| [钱包查询汇款码列表](https://open.oceanengine.com/labels/7/docs/1859992775252292) | Finance->WalletRemittanceCodeListGet() | 巨量营销 |

## Workbench 工作台账户管理

| 方法名称                               | 调用方法                                             | 支持平台                       |
| -------------------------------------- | ---------------------------------------------------- | ------------------------------ |
| 获取工作台下账户列表                   | Workbench->CustomerCenterAdvertiserList()            | 巨量广告、巨量千川、巨量本地推 |
| 查询合作组织                           | Workbench->BusinessPlatformPartnerOrganizationList() | 巨量广告                       |
| 获取工作台（原纵横组织）下所有主体信息 | Workbench->BusinessPlatformCompanyInfoGet()          | 巨量广告                       |
| 获取主体下的账户列表                   | Workbench->BusinessPlatformCompanyAccountGet()       | 巨量广告                       |
| [获取旧版巨量引擎工作台下账户列表](https://open.oceanengine.com/labels/7/docs/1696710519607296) | Workbench->MajordomoAdvertiserSelect() | 巨量营销 |

## Workbench / WorkspaceUpgrade 升级版工作台账户管理

| 方法名称 | 调用方法 | 请求方式 |
| -------- | -------- | -------- |
| [获取升级版巨量引擎工作台下账户列表](https://open.oceanengine.com/labels/7/docs/1829550825614739) | Workbench->WorkspaceUpgrade->EbpAdvertiserList() | GET |
| [创建获取升级版巨量引擎工作台账户任务](https://open.oceanengine.com/labels/7/docs/1829552494525707) | Workbench->WorkspaceUpgrade->EbpAdvertiserTaskCreate() | POST |
| [下载获取升级版巨量引擎工作台账户任务结果](https://open.oceanengine.com/labels/7/docs/1829552986209882) | Workbench->WorkspaceUpgrade->EbpAdvertiserTaskDownload() | GET |
| [查询获取升级版巨量引擎工作台账户任务状态](https://open.oceanengine.com/labels/7/docs/1829552777525449) | Workbench->WorkspaceUpgrade->EbpAdvertiserTaskList() | GET |
| [获取工作台组织关系（升级版）](https://open.oceanengine.com/labels/7/docs/1829551362400384) | Workbench->WorkspaceUpgrade->EbpLevelGet() | GET |
| [EBP用户角色接口权限查询](https://open.oceanengine.com/labels/7/docs/1872666215168064) | Workbench->WorkspaceUpgrade->EbpRolePermissionGet() | GET |
| [工作台组织管理——查看账户绑定组织](https://open.oceanengine.com/labels/7/docs/1873740163136728) | Workbench->WorkspaceUpgrade->EbpAdvBindGroupGet() | GET |
| [工作台组织管理——绑定账户](https://open.oceanengine.com/labels/7/docs/1873739341685916) | Workbench->WorkspaceUpgrade->EbpGroupBindAccountCreate() | POST |
| [工作台组织管理——解绑账户](https://open.oceanengine.com/labels/7/docs/1873738023776650) | Workbench->WorkspaceUpgrade->EbpGroupBindAccountDelete() | POST |
| [工作台组织管理——组织内账户转移](https://open.oceanengine.com/labels/7/docs/1873738841264328) | Workbench->WorkspaceUpgrade->EbpGroupBindAccountUpdate() | POST |
| [工作台组织管理——创建子组织](https://open.oceanengine.com/labels/7/docs/1873739066289152) | Workbench->WorkspaceUpgrade->EbpSubGroupCreate() | POST |
| [查看异步任务执行进度/结果](https://open.oceanengine.com/labels/7/docs/1873739525036032) | Workbench->WorkspaceUpgrade->EbpTaskInfoGet() | GET |
| [添加资产共享](https://open.oceanengine.com/labels/7/docs/1848327327721671) | Workbench->WorkspaceUpgrade->ToolsEbpAssetAuth() | POST |
| [取消资产共享](https://open.oceanengine.com/labels/7/docs/1848328204842138) | Workbench->WorkspaceUpgrade->ToolsEbpAssetAuthCancel() | POST |
| [查询资产共享范围](https://open.oceanengine.com/labels/7/docs/1848326390305163) | Workbench->WorkspaceUpgrade->ToolsEbpAssetAuthList() | GET |
| [获取组织认证及授权主体列表](https://open.oceanengine.com/labels/7/docs/1855089467521035) | Workbench->WorkspaceUpgrade->ToolsEbpSubjectList() | GET |

工作台异步任务下载接口 `Workbench->WorkspaceUpgrade->EbpAdvertiserTaskDownload()` 返回文件内容时，使用 `send()->getBody()` 获取原始响应，不对文件调用 `getJsonBody()`。
