# Sequence 文件格式

Sequence 文件用于表达一个具体问题下的服务调用时序。插件从 `.codemap/sequences/**/*.json` 读取文件，渲染为 RPC 泳道时序图，并允许人工调整标题、泳道、连线、备注和源码证据。

外部 AI 生成 sequence 时只需要写 JSON 文件，不需要调用插件内置 AI。

## 写入规则

写入 `.codemap/sequences/<name>.json` 或 `.codemap/sequences/<topic>/<name>.json` 的文件内容必须是严格 JSON：

- 文件内容必须从 `{` 开始，到 `}` 结束，只包含一个 JSON object。
- 不要包含 Markdown code fence，例如不要把 ```json 或 ``` 写进文件。
- 不要在 JSON 前后添加解释文字、标题、日志或自然语言说明。
- 不要使用注释、尾逗号、单引号或未加引号的 key。
- 所有字符串必须使用双引号；字符串内部的双引号必须写成 `\"`，反斜杠必须写成 `\\`，换行必须写成 `\n`。
- `snippet`、`note`、`summary` 等文本字段如果包含代码片段，优先压缩成单行；如果转义风险较高，可以省略该字段或写空字符串。
- 数字字段例如 `order`、`costMs`、`delayMs` 必须写数字，不要写成带单位的字符串。
- 写入文件前必须先用 `JSON.parse` 校验。无法通过解析时，不要保存文件。

推荐外部 AI 在最终写文件前执行等价校验：

```bash
node -e "const fs=require('fs'); JSON.parse(fs.readFileSync(process.argv[1],'utf8'))" .codemap/sequences/<topic>/<name>.json
```

## 存放位置

```text
.codemap/sequences/<name>.json
.codemap/sequences/<topic>/<name>.json
```

文件名建议使用可读的短横线命名，例如：

```text
.codemap/sequences/order/order-create-sequence.json
```

## 顶层结构

```json
{
  "version": 1,
  "id": "order-create-sequence",
  "title": "订单创建 RPC 时序",
  "description": "",
  "views": [],
  "anchors": [],
  "manualOverrides": [],
  "metadata": {
    "createdBy": "external-ai",
    "expressionType": "sequence",
    "updatedAt": "2026-06-17T00:00:00.000Z"
  }
}
```

约束：

- `version` 固定为 `1`。
- `views` 只放一个元素，且 `type` 必须是 `sequence`。
- `description` 可以留空；当前 UI 主要使用 `title`。
- `manualOverrides` 由插件保存人工编辑时追加，外部 AI 初始生成时可以给空数组。

## Sequence View

```json
{
  "id": "view-sequence",
  "type": "sequence",
  "title": "订单创建 RPC 时序",
  "summary": "",
  "participants": [],
  "laneGroups": [],
  "messages": []
}
```

### participants

泳道列表，顺序就是图上从左到右的顺序。

```json
{
  "id": "order-service",
  "label": "订单服务",
  "kind": "service",
  "color": "#4EC9B0",
  "fontSize": "medium"
}
```

字段：

- `id`：稳定 ID，只使用字母、数字、中文、`_`、`-` 更稳妥。
- `label`：UI 显示名称。
- `kind`：可选，通常使用 `service`、`gateway`、`db`、`queue`。
- `color`：可选泳道颜色，使用十六进制颜色字符串，例如 `#4EC9B0`、`#C586C0`。
- `fontSize`：可选泳道标题字号，使用 `small`、`medium`、`large`、`xlarge`。
- 省略 `color` / `fontSize` 表示使用插件默认样式。

### laneGroups

可选。用于把多个泳道折叠成一个组，之后仍可完整拆分。

```json
{
  "id": "group-fulfillment",
  "label": "履约链路",
  "participantIds": ["inventory-service", "payment-service"],
  "collapsed": true,
  "color": "#C586C0",
  "fontSize": "large"
}
```

### messages

连线列表，`order` 决定时序编号。

```json
{
  "id": "msg-1",
  "from": "order-service",
  "to": "inventory-service",
  "label": "ReserveStock",
  "kind": "call",
  "order": 1,
  "color": "#5F8EE8",
  "fontSize": "medium",
  "costMs": 18,
  "delayMs": 0,
  "note": "预留库存",
  "evidence": [
    {
      "kind": "symbol",
      "path": "internal/services/order/service.go",
      "symbol": "CreateOrder",
      "hintLine": 47
    }
  ]
}
```

字段：

- `from` / `to`：必须引用 `participants[].id`。如果引用了不存在的 ID，插件会尽量补齐，但外部 AI 应避免这样做。
- `label`：连线显示文本，建议使用 RPC、函数或事件名。
- `kind`：只使用 `call` 或 `post`。`call` 表示同步请求，`post` 表示异步消息、事件、通知。
- `order`：正整数，UI 按它表达顺序；同值时按数组顺序兜底。
- `color`：可选连线颜色，使用十六进制颜色字符串，例如 `#5F8EE8`、`#FFB000`。
- `fontSize`：可选连线文本字号，使用 `small`、`medium`、`large`、`xlarge`。
- 省略 `color` / `fontSize` 表示使用插件默认样式。
- `costMs` / `delayMs`：可选数字。
- `note`：可选，一句话说明该调用的业务含义。
- `evidence`：可选源码证据，支持 Ctrl+点击跳转代码。

## 源码证据 Anchor

```json
{
  "kind": "symbol",
  "path": "internal/services/payment/service.go",
  "symbol": "AuthorizePayment",
  "receiver": "Service",
  "signature": "AuthorizePayment(ctx context.Context, profile repository.UserProfile, amount int64)",
  "language": "go",
  "hintLine": 22,
  "snippet": "func (s *Service) AuthorizePayment(...)"
}
```

最重要的是 `path`、`symbol`、`hintLine`。`hintLine` 只是跳转提示，代码变动后可能失效；`path + symbol` 才是更稳定的匹配依据。

## 最小示例

```json
{
  "version": 1,
  "id": "order-create-sequence",
  "title": "订单创建 RPC 时序",
  "description": "",
  "views": [
    {
      "id": "view-sequence",
      "type": "sequence",
      "title": "订单创建 RPC 时序",
      "summary": "",
      "participants": [
        { "id": "api", "label": "API 网关", "kind": "gateway", "color": "#5F8EE8", "fontSize": "medium" },
        { "id": "order-service", "label": "订单服务", "kind": "service", "color": "#4EC9B0", "fontSize": "large" },
        { "id": "inventory-service", "label": "库存服务", "kind": "service", "color": "#C586C0", "fontSize": "medium" }
      ],
      "laneGroups": [],
      "messages": [
        {
          "id": "msg-1",
          "from": "api",
          "to": "order-service",
          "label": "CreateOrder",
          "kind": "call",
          "order": 1,
          "color": "#5F8EE8",
          "fontSize": "medium",
          "note": "接收下单请求",
          "evidence": [
            { "kind": "symbol", "path": "cmd/api/main.go", "symbol": "main", "hintLine": 14 }
          ]
        },
        {
          "id": "msg-2",
          "from": "order-service",
          "to": "inventory-service",
          "label": "ReserveStock",
          "kind": "call",
          "order": 2,
          "color": "#FFB000",
          "fontSize": "large",
          "note": "预留库存",
          "evidence": [
            { "kind": "symbol", "path": "internal/services/order/service.go", "symbol": "CreateOrder", "hintLine": 47 }
          ]
        }
      ]
    }
  ],
  "anchors": [],
  "manualOverrides": [],
  "metadata": {
    "createdBy": "external-ai",
    "expressionType": "sequence"
  }
}
```
