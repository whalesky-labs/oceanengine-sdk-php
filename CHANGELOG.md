# 更新日志

本文件记录项目的主要功能、修复、重构和工程变更。每个版本必须按分类记录用户可见的更新内容。

## [未发布]

### 文档

- 补充千川乘方直播和商品计划的放量投放、达人 ADV 及全域升级说明，区分新建计划和创建调控任务时的出价方式字段位置。

### 测试

- 增加千川乘方计划新建、编辑、全域升级和调控任务创建的请求测试，验证 SDK 原样发送放量参数和预估值。

## [4.2.0] - 2026-12-22

### 新增

- 巨量营销账户管理新增 3 个接口，支持查询投放账户注销申请批次、查询注销详情和提交闲置账户恢复申请。
- 补齐智擎版全域投放项目创建接口 `UniProjectCreate()`。

### 修复

- 修正千川 `GlobalPromotion->UniPromotionAdMaterialDelete()` 的请求方式，由 GET 改为 POST JSON，与 PC 端入口及官方协议一致。

### 废弃

- 千川将于 2027 年 1 月 4 日下线全域计划新建和编辑接口。SDK 保留并标记两组旧入口，迁移方式见[千川模块文档](https://github.com/whalesky-labs/oceanengine-sdk-php/blob/4.2.0/docs/JULIANGQIANCHUAN.md#pcfullpromotion-千川-pc-全域推广)。

### 测试

- 增加账户、智擎版和千川的接口契约测试，覆盖模块调用、请求方法、授权头和参数透传。

### 构建

- 按项目格式规则整理核心组件和测试文件的类型注释、类引用与方法顺序。

## [4.1.0] - 2026-12-08

### 新增

- 新增 42 个账号接口和 41 个工具接口，覆盖工作台账户与资产共享、资金管理、智擎版调控任务、素材起量与诊断等能力，均通过 RpcRequest 薄封装透传参数。
- 支持获取应用级 Token 和查询不活跃账户；请求可声明 App-Access-Token 或不携带 Token，原有业务接口继续使用 Access-Token，已有 RequestInterface 实现保持兼容。
- 新增 46 个营销、素材、报表和星图接口，覆盖智擎版项目与优化目标、转化回传鉴权、试玩素材、异步报表和工作台星广联投。
- 新增 32 个千川与本地推接口，覆盖乘方投放、新版项目、素材、账户预算及投放工具；连同前述接口，本轮共新增 161 个封装，完成 2026 年 12 月 7 日公开文档核查清单。

### 修复

- 修正千川「获取调控任务列表」为 GET 查询，与官方协议一致。
- 修正千川「更新账户日预算」为 POST JSON 请求，与官方协议一致。
- 兼容 Guzzle 8 的异常层级及响应访问方式，将无响应请求和网络错误统一转换为 SDK 异常，保留 HTTP 错误的状态码和响应体。
- 修复 Guzzle 8 在 Swoole legacy cURL Hook 下清理不支持的回调而失败的问题，保持自定义 Handler 优先级和上传传输行为。

### 变更

- 将 Guzzle 依赖范围扩展为 `^7.16.3 || ^8.0.0`，继续支持 PHP 8.0 和 Guzzle 7；Guzzle 8 网络异常沿用现有重试配置。

### 文档

- 补充账号、工具接口的中文类描述、官方来源及模块调用清单，提供应用级 Token、素材起量编辑和工作台原始文件下载说明。
- 补充营销、素材、数据报表和星图的模块调用清单及官方来源，说明转化回传鉴权参数由调用方提供。
- 补充千川与本地推模块调用清单及图片上传说明，明确账户预算更新的请求方法。
- 更新 Guzzle 7/8 兼容范围、异常映射和 Swoole legacy Hook 传输说明。

### 测试

- 增加请求级授权头隔离与兼容性测试、账号和工具接口契约快照及模块/模拟传输验证，覆盖素材起量编辑和参数原样传输。
- 扩展营销、素材、报表和星图接口契约测试，并验证新增智擎版项目模块不会影响旧版 ProjectManagement 简写调用。
- 补齐全部 162 条新增或修正接口的契约测试，增加图片 multipart 文件字节和工作台原始文件下载的本地集成验证。
- 增加无响应错误、连接与网络异常、重试上限/开关、HTTP/业务限流和自定义 Handler 的双版本回归测试。

### 构建

- CI 分别验证 PHP 8.0/8.2 与 Guzzle 7/8，增加 Swoole 6.2.2 的 legacy/native Hook 及本地上传下载集成检查。

## [4.0.5] - 2026-11-20

### 新增

- 新增工作台视频素材相关 API。
- 新增根目录 `AGENTS.md`，统一约束项目开发、测试、提交、推送和发布流程。
- 业务与 OAuth 客户端支持按实例注入 Guzzle Handler 和脱敏响应诊断日志。

### 修复

- 规范版本标签解析，统一处理带 `v` 和不带 `v` 前缀的语义化版本，避免版本排序错误。
- 修复 CHANGELOG 校验脚本与项目 PHP 8.0 最低版本要求不兼容的问题。
- Swoole legacy cURL Hook 下，共享 HTTP 传输默认请求未压缩响应，避免多个 API 读取到未解压的 `deflate` 数据。
- 修复本地文件上传在 cURL 中丢失 multipart 文件的问题，并支持解码压缩上传回包。
- 修复 PHP 8.0 下请求参数校验因访问非公开属性而失败的问题。

### 变更

- 统一要求每次项目变更按分类同步记录到对应版本的 `CHANGELOG.md` 段落。
- 将 Guzzle 依赖升级至 `^7.16.3`，保留 PHP 8.0 支持。

### 测试

- 增加本地回环传输回归，验证业务 GET、OAuth POST、multipart 文件字节、严格 JSON 和脱敏响应日志。

### 构建

- 增加 Conventional Commits 提交信息校验，以及提交前、推送前和 CI 中的 CHANGELOG 格式及同步校验。
- 增加项目规范自动校验，确保 `AGENTS.md`、Composer、Hooks、CI 和发布流程保持一致。
- 按项目现有 PHP 格式化规则整理 CHANGELOG 校验脚本。
- 发布工作流提取对应版本的完整 CHANGELOG 内容作为 GitHub Release 正文。
- 允许归档后保留空的 `[未发布]` 段，正式版本段仍需包含分类和变更条目。

### 文档

- 补充项目规范入口、CHANGELOG 分类规范、Git Hooks 启用方式和发布规则。
- 说明 Swoole legacy cURL Hook 下的响应编码协商、传输入口和脱敏诊断配置。

## [4.0.3] - 2026-04-30

### 修复

- 隔离上传请求与共享 HTTP 客户端，改用 cURL 文件 postfields 传输文件。

### 构建

- 新增支持标签触发、手动发布和自动递增版本的 GitHub Actions 发布流程。
- 增加 Composer 校验、依赖安装、测试、标签推送和 GitHub Release 发布步骤。
- 增加发布并发控制，并补充中文化的工作流描述和运行名称。

## [4.0.2] - 2026-04-30

### 变更

- 移除 `composer.json` 中显式维护的包版本号，改由发布标签管理版本。

## [4.0.1] - 2026-04-30

### 修复

- 本地文件上传请求关闭自动重试，避免文件流在重试过程中产生不可预期行为。

### 文档

- 更新 README 头部信息及上传重试说明。

## [4.0.0] - 2026-04-29

### 新增

- 增加 FPM、CLI、Swoole 等运行环境的自动适配，并支持手动指定运行模式。
- 支持通过客户端配置 TLS 证书校验开关及 CA 路径。
- 强化视频素材上传参数和文件校验。

### 修复

- 修复 JSON 编码失败时的异常类型问题，并同步异常对象的 code/message。

### 变更

- 统一 PHP 8.0+ 类型声明、方法签名和接口定义。
- 将重试配置隔离到客户端实例，避免并发或多实例之间相互污染。

### 测试

- 补充 HTTP、OAuth、认证、接口请求结构和按模块执行的集成测试。

### 构建

- 改善 CI 中的模块发现、Composer 校验和 GitHub 自动化配置。

### 文档

- 更新 README、配置说明、贡献指南和测试说明。

## [3.0.8] - 2026-02-12

### 新增

- 新增工作台升级版接口能力，并将资产管理能力迁移到对应升级版模块。
- 新增 15 个 EBP 商品库接口。
- 新增 14 个 EBP 小程序和小游戏接口。
- 新增 8 个 EBP 应用接口。
- 支持通过 `WorkspaceUpgrade()` 调用升级版工作台子模块。

### 文档

- 补充接口清单和调用说明。

### 测试

- 增加可执行测试脚本。

## [3.0.7] - 2026-01-07

### 新增

- 新增 GlobalPlanningTool 全域计划调控接口，支持调控任务设置、预算、投放时长、直播一键控量计划创建及状态更新。

### 修复

- 修复事件管理资产接口 URL 路径错误。

### 测试

- 补充事件管理资产相关接口测试。

## [3.0.6] - 2025-10-24

### 新增

- 新增获取商品全域可授权店铺列表接口。
- 新增广告主申请全域推广授权接口。

### 文档

- 同步更新千川接口文档。

## [3.0.5] - 2025-10-21

### 新增

- 新增随心推全域订单数据查询接口。
- 新增随心推全域订单素材列表查询接口。

### 文档

- 同步更新千川接口文档。

## [3.0.4] - 2025-09-04

### 新增

- 新增千川全域推广授权初始化接口，用于处理商品全域投放授权场景。

### 文档

- 同步更新账号相关接口说明。

## [3.0.3] - 2025-08-29

### 新增

- 新增 PC 端全域推广计划、素材、商品、抖音号授权和商品选择等管理接口。
- 新增随心推全域订单预算追加及续费建议延长投放时长接口。

### 文档

- 同步更新千川全域推广接口说明。

## [3.0.2] - 2025-08-20

### 修复

- 修复命名空间及空间命名问题。

## [3.0.1] - 2025-08-20

### 新增

- 新增巨量千川财务相关接口。

## [3.0.0] - 2025-08-01

### 新增

- 新增随心推全域 API。

### 修复

- 修复 `OceanEngineException` 类型问题。

### 变更

- 将 HTTP 客户端升级到 GuzzleHttp，并优化客户端配置管理。

### 构建

- 添加安全的 `env.example` 配置示例。

### 文档

- 补充配置指南，并修正文档路径、描述及过时内容。

## [2.0.0] - 2025-06-10

### 新增

- 抽离通用 Account 模块，统一支持巨量广告、巨量千川、巨量本地推和巨量星图的账号能力。
- 新增或完善巨量广告的广告主、代理商账号、工作台、资金流水、升级版广告、Dou+、订阅服务、数据报表、DMP 人群、商品、素材、建站、飞鱼线索、青鸟线索、数据上报和工具等 API。
- 新增巨量本地推 API，并将其纳入通用模块结构。
- 补充巨量星图 API 文档和巨量千川代理商账号、工作台账号管理接口。

### 修复

- 修复模块自动加载、模块引入、广告主信息参数、API 文件路径、方法名和测试示例等问题。

### 变更

- 重构核心模块、OAuth、请求参数处理、异常处理和数据报表模块。
- 合并巨量广告、千川和本地推的工具及素材管理模块。
- 优化 API 参数配置和核心类型安全，移除冗余参数方法及不再需要的依赖。

### 文档

- 更新 README、账号、千川、星图、工具、素材和数据报表接口文档。

### 测试

- 增加测试文件，优化测试示例和异常信息。

## [1.0.6] - 2026-04-30（历史标签）

### 变更

> `1.0.6` 与 `4.0.3` 指向同一个 Git 提交。当前版本线应优先参考 `4.x` 标签。

### 修复

- 隔离上传请求与共享 HTTP 客户端，改用 cURL 文件 postfields 传输文件。

### 构建

- 新增支持手动和自动版本发布的 GitHub Actions 工作流，并补充测试、标签和 Release 发布步骤。

## [1.0.5] - 2025-06-02

### 新增

- 新增获取全域建议预算和全域预估效果接口。

### 修复

- 修复 `OceanEngineAuth` 类型问题。

## [1.0.4] - 2025-03-14

### 新增

- 补充部分已上线接口能力。

## [1.0.3] - 2025-02-23

### 修复

- 修复 `OceanEngineAuth` 引用方式错误。

## [1.0.2] - 2025-01-10

### 新增

- 新增巨量星图 API 和配套文档。

### 修复

- 修正千川接口文件路径、方法名、账号信息说明和 README 内容。

### 变更

- 区分巨量千川与巨量广告的授权链接。

## [1.0.1] - 2025-01-10

### 修复

- 修正项目名称。

## [1.0.0] - 2025-01-10

### 新增

- 建立项目基础结构、测试配置和 README。
- 完成巨量千川账号管理、资金管理、资产管理、工具、数据推送、数据报表和广告管理等基础能力。
- 补充巨量星图基础 API 能力。

### 变更

- 移除不再需要的 Hyperf 和 GuzzleHttp 依赖。

[未发布]: https://github.com/whalesky-labs/oceanengine-sdk-php/compare/4.0.3...HEAD
[4.0.3]: https://github.com/whalesky-labs/oceanengine-sdk-php/releases/tag/4.0.3
[4.0.2]: https://github.com/whalesky-labs/oceanengine-sdk-php/releases/tag/4.0.2
[4.0.1]: https://github.com/whalesky-labs/oceanengine-sdk-php/releases/tag/4.0.1
[4.0.0]: https://github.com/whalesky-labs/oceanengine-sdk-php/releases/tag/4.0.0
[3.0.8]: https://github.com/whalesky-labs/oceanengine-sdk-php/releases/tag/3.0.8
[3.0.7]: https://github.com/whalesky-labs/oceanengine-sdk-php/releases/tag/3.0.7
[3.0.6]: https://github.com/whalesky-labs/oceanengine-sdk-php/releases/tag/3.0.6
[3.0.5]: https://github.com/whalesky-labs/oceanengine-sdk-php/releases/tag/3.0.5
[3.0.4]: https://github.com/whalesky-labs/oceanengine-sdk-php/releases/tag/3.0.4
[3.0.3]: https://github.com/whalesky-labs/oceanengine-sdk-php/releases/tag/3.0.3
[3.0.2]: https://github.com/whalesky-labs/oceanengine-sdk-php/releases/tag/3.0.2
[3.0.1]: https://github.com/whalesky-labs/oceanengine-sdk-php/releases/tag/3.0.1
[3.0.0]: https://github.com/whalesky-labs/oceanengine-sdk-php/releases/tag/3.0.0
[2.0.0]: https://github.com/whalesky-labs/oceanengine-sdk-php/releases/tag/2.0.0
[1.0.6]: https://github.com/whalesky-labs/oceanengine-sdk-php/releases/tag/1.0.6
[1.0.5]: https://github.com/whalesky-labs/oceanengine-sdk-php/releases/tag/v1.0.5
[1.0.4]: https://github.com/whalesky-labs/oceanengine-sdk-php/releases/tag/v1.0.4
[1.0.3]: https://github.com/whalesky-labs/oceanengine-sdk-php/releases/tag/v1.0.3
[1.0.2]: https://github.com/whalesky-labs/oceanengine-sdk-php/releases/tag/v1.0.2
[1.0.1]: https://github.com/whalesky-labs/oceanengine-sdk-php/releases/tag/v1.0.1
[1.0.0]: https://github.com/whalesky-labs/oceanengine-sdk-php/releases/tag/v1.0.0
