# Trace 文件格式

Trace 文件用于表达一次空间代码追踪工作台：卡片、连线、布局、备注和人工判断。插件从 `.codemap/traces/**/*.json` 读取文件，打开后会根据每张卡片的 `anchor` 从当前 workspace 重新读取源码。

外部 AI 生成 trace 时只需要写 JSON 文件，不需要生成源码内容，也不需要调用插件内置 AI。

## 写入规则

写入 `.codemap/traces/<name>.json` 或 `.codemap/traces/<topic>/<name>.json` 的文件内容必须是严格 JSON：

- 文件内容必须从 `{` 开始，到 `}` 结束，只包含一个 JSON object。
- 不要包含 Markdown code fence，例如不要把 ```json 或 ``` 写进文件。
- 不要在 JSON 前后添加解释文字、标题、日志或自然语言说明。
- 不要使用注释、尾逗号、单引号或未加引号的 key。
- 所有字符串必须使用双引号；字符串内部的双引号必须写成 `\"`，反斜杠必须写成 `\\`，换行必须写成 `\n`。
- `note`、`summary` 等文本字段如果包含代码片段，优先压缩成单行；如果转义风险较高，可以省略该字段或写空字符串。
- 数字字段例如 `x`、`y`、`width`、`height`、`line`、`column`、`zoom` 必须写数字，不要写成带单位的字符串。
- 写入文件前必须先用 `JSON.parse` 校验。无法通过解析时，不要保存文件。

推荐外部 AI 在最终写文件前执行等价校验：

```bash
node -e "const fs=require('fs'); JSON.parse(fs.readFileSync(process.argv[1],'utf8'))" .codemap/traces/<topic>/<name>.json
```

## 存放位置

```text
.codemap/traces/<name>.json
.codemap/traces/<topic>/<name>.json
```

文件名建议使用可读的短横线命名，例如：

```text
.codemap/traces/order/order-create-trace.json
```

## 顶层结构

```json
{
  "version": 1,
  "title": "订单创建 Trace",
  "savedAt": "2026-06-17T00:00:00.000Z",
  "state": {}
}
```

插件也兼容直接把 `state` 放在顶层的旧格式，但外部 AI 应优先使用上面的包装结构。

## state

```json
{
  "v": 1,
  "title": "订单创建 Trace",
  "rootAnchor": null,
  "cards": [],
  "connections": [],
  "selection": null,
  "history": [],
  "pan": { "x": 0, "y": 0 },
  "zoom": 1,
  "ui": {
    "cardsLocked": false,
    "sidePanel": {
      "x": 12,
      "y": 12,
      "collapsed": false,
      "activeTab": "cards",
      "noteFilter": "all"
    }
  },
  "annotations": {
    "cards": {},
    "lines": {},
    "connections": {}
  }
}
```

约束：

- `v` 固定为 `1`。
- `sources` 不需要写入文件。保存时插件会移除源码缓存；打开时按卡片 `anchor` 重新读取。
- `pan` / `zoom` 控制初始画布位置和缩放。
- `ui.cardsLocked` 控制打开文件后是否锁定全部卡片。`true` 表示卡片不能拖动，源码卡片不能滚动；`false` 表示正常编辑。
- `selection` 可以为 `null`，也可以是某张卡片或连线 ID。

## Anchor

卡片用 `anchor` 定位源码。

```json
{
  "file": "internal/services/order/service.go",
  "line": 36,
  "column": 1,
  "endColumn": 20,
  "symbolName": "CreateOrder"
}
```

字段：

- `file`：相对 workspace root 的路径。
- `line`：1-based 行号。
- `column` / `endColumn`：可选，1-based 列号。
- `symbolName`：函数、方法或符号名，推荐填写。

## cards

```json
{
  "id": "card:internal/services/order/service.go#36#CreateOrder",
  "anchor": {
    "file": "internal/services/order/service.go",
    "line": 36,
    "symbolName": "CreateOrder"
  },
  "label": "CreateOrder",
  "kind": "root",
  "source": "external-ai",
  "summary": "",
  "x": 80,
  "y": 80,
  "w": 560,
  "h": 420,
  "layoutLocked": false,
  "scrollTop": 0,
  "sourceRange": null,
  "focusLine": 36
}
```

字段：

- `id`：建议使用 `card:<file>#<line>#<symbolName>`，连接线会引用它。
- `kind`：常用 `root`、`caller`、`callee`、`manual`、`text`。
- `source`：来源标记，常用 `graph`、`lsp`、`manual`、`external-ai`；手动补充的代码卡片使用 `manual`。
- `x` / `y` / `w` / `h`：画布布局，单位是像素。
- `focusLine`：打开源码卡片后高亮的行。
- `summary`：可选摘要，插件会显示在卡片内。

### 文本卡片

文本卡片用于表达业务背景、假设、人工判断、TODO 或无法直接绑定到代码 token 的说明。文本卡片不需要 `anchor`，也不会加载源码。

```json
{
  "id": "text:retry-policy",
  "anchor": null,
  "label": "重试策略",
  "kind": "text",
  "source": "manual",
  "text": "支付失败后进入异步重试队列，订单主流程只感知最终状态。",
  "color": "#FFB000",
  "fontSize": "large",
  "colorBackground": true,
  "x": 720,
  "y": 120,
  "w": 320,
  "h": 220
}
```

字段：

- `id`：建议使用 `text:<short-name>`，连接线会引用它。
- `anchor`：固定为 `null`。
- `label`：卡片标题。
- `text`：卡片正文，必须是 JSON 字符串。
- `color`：正文颜色，建议使用下方内置色板值。
- `fontSize`：正文字号，可选 `small`、`medium`、`large`。
- `colorBackground`：可选，布尔值。`true` 表示背景跟随正文颜色弱高亮；`false` 表示只改变正文颜色，背景保持中性。省略时按 `true` 处理。
- 文本卡片可以和代码卡片、其它文本卡片建立 `connections`。由于没有源码 token，连线会连接到卡片边缘。

## connections

```json
{
  "id": "conn-order-payment",
  "fromCardId": "card:internal/services/order/service.go#36#CreateOrder",
  "fromLine": 57,
  "fromColumn": 18,
  "fromSymbolName": "AuthorizePayment",
  "toCardId": "card:internal/services/payment/service.go#22#AuthorizePayment",
  "toLine": 22,
  "toColumn": 1,
  "toSymbolName": "AuthorizePayment",
  "kind": "callee",
  "status": "auto"
}
```

字段：

- `fromCardId` / `toCardId`：必须引用 `cards[].id`。
- `fromLine` / `toLine`：用于把连线锚到源码行。
- `kind`：常用 `callee`、`caller`、`manual`。
- `status`：可选，常用 `auto`、`confirmed`、`important`、`doubt`、`wrong`、`manual`、`muted`。
- `fromAnchorStatus` / `toAnchorStatus`：插件打开文件后维护的定位状态，外部 AI 一般不需要写。`ambiguous` 表示找到多个可能 token，主图使用实线提示；`missing` 表示找不到可靠 token，主图使用虚线提示。
- 对于 `ambiguous` 或 `missing` 的端点，可以在 Trace 视图中拖动端点到正确 token 上重新绑定，保存后会更新对应的 `Line`、`Column`、`EndColumn`、`SymbolName` 字段。

## annotations

卡片备注：

```json
{
  "annotations": {
    "cards": {
      "card:internal/services/order/service.go#36#CreateOrder": {
        "note": "订单创建入口，负责串联库存、价格和支付。",
        "color": "#4EC9B0",
        "fontSize": "medium"
      }
    },
    "lines": {},
    "connections": {}
  }
}
```

行备注：

```json
{
  "annotations": {
    "lines": {
      "card:internal/services/order/service.go#36#CreateOrder:57": {
        "note": "这里发起支付授权。",
        "color": "#DCDCAA",
        "fontSize": "large",
        "tags": ["important"]
      }
    }
  }
}
```

连线备注：

```json
{
  "annotations": {
    "connections": {
      "conn-order-payment": {
        "note": "同步调用，失败会中断订单创建。",
        "color": "#C586C0",
        "fontSize": "large",
        "status": "confirmed",
        "hidden": false
      }
    }
  }
}
```

`color` 是可选备注高亮色，可用于卡片备注、行备注和连线备注。建议使用插件内置色板值：`#4EC9B0`、`#DCDCAA`、`#C586C0`、`#569CD6`、`#CE9178`、`#B5CEA8`、`#00D4FF`、`#FF4D6D`、`#FFB000`、`#7CFF6B`、`#9B5CFF`、`#00E676`。省略时使用默认 `#4EC9B0`。

`fontSize` 是可选备注字号，可用于卡片备注、行备注和连线备注。可选值为 `small`、`medium`、`large`，省略时使用 `medium`。需要在缩放后仍然突出显示的重点备注建议使用 `large`。

## 最小示例

```json
{
  "version": 1,
  "title": "订单创建 Trace",
  "savedAt": "2026-06-17T00:00:00.000Z",
  "state": {
    "v": 1,
    "title": "订单创建 Trace",
    "rootAnchor": {
      "file": "internal/services/order/service.go",
      "line": 36,
      "symbolName": "CreateOrder"
    },
    "cards": [
      {
        "id": "card:internal/services/order/service.go#36#CreateOrder",
        "anchor": {
          "file": "internal/services/order/service.go",
          "line": 36,
          "symbolName": "CreateOrder"
        },
        "label": "CreateOrder",
        "kind": "root",
        "source": "external-ai",
        "summary": "订单创建入口。",
        "x": 80,
        "y": 80,
        "w": 560,
        "h": 420,
        "layoutLocked": false,
        "scrollTop": 0,
        "sourceRange": null,
        "focusLine": 36
      }
    ],
    "connections": [],
    "selection": null,
    "history": [],
    "pan": { "x": 0, "y": 0 },
    "zoom": 1,
    "ui": {
      "cardsLocked": false,
      "sidePanel": {
        "x": 12,
        "y": 12,
        "collapsed": false,
        "activeTab": "cards",
        "noteFilter": "all"
      }
    },
    "annotations": {
      "cards": {},
      "lines": {},
      "connections": {}
    }
  }
}
```
