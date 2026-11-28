@extends('layouts.app')

@push('styles')
<style>
.plan-node {
    border-left: 3px solid #dee2e6;
    padding-left: 14px;
    margin-left: 6px;
}
.plan-card {
    border-left: 4px solid #0d6efd;
    transition: box-shadow 0.15s ease;
}
.plan-card.severity-hot { border-left-color: #dc3545; background-color: #fff8f8; }
.plan-card.severity-warm { border-left-color: #fd7e14; background-color: #fffcf5; }
.plan-card.severity-ok { border-left-color: #198754; }
</style>
@endpush

@section('content')
<div class="container-fluid py-3">
    <x-ui-trust-indicator message="100% Client-Side: Your database schemas, EXPLAIN ANALYZE plans, and query filters never leave your browser." />

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <p class="text-muted mb-0">
            Paste PostgreSQL (<code>FORMAT JSON</code> or text) or MySQL (<code>FORMAT=JSON</code> or tabular) <code>EXPLAIN ANALYZE</code> output to visualize execution bottlenecks, row estimate skew, disk spills, and missing index fixes.
        </p>
        <div class="dropdown">
            <button class="btn btn-outline-primary btn-sm dropdown-toggle fw-semibold" type="button" id="sampleExplainBtn" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-database me-1"></i> Load Sample EXPLAIN Plan
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="sampleExplainBtn">
                <li><a class="dropdown-item sample-plan" data-plan="pg_json" href="#">PostgreSQL JSON (Seq Scan + Disk Sort)</a></li>
                <li><a class="dropdown-item sample-plan" data-plan="pg_text" href="#">PostgreSQL Text (Nested Loop Misestimate)</a></li>
                <li><a class="dropdown-item sample-plan" data-plan="mysql_json" href="#">MySQL FORMAT=JSON (Full Scan + Filesort)</a></li>
                <li><a class="dropdown-item sample-plan" data-plan="mysql_table" href="#">MySQL Tabular EXPLAIN (ALL + Using temporary)</a></li>
            </ul>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Left Input -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-terminal text-primary me-2"></i>EXPLAIN / EXPLAIN ANALYZE Input</h6>
                    <div class="btn-group btn-group-sm">
                        <button type="button" class="btn btn-outline-secondary" id="btnClearPlan"><i class="bi bi-trash me-1"></i>Clear</button>
                    </div>
                </div>
                <div class="card-body">
                    <textarea id="explainInput" class="form-control font-monospace small mb-3" rows="16" spellcheck="false" placeholder="Paste EXPLAIN (ANALYZE, BUFFERS, FORMAT JSON) or plain EXPLAIN ANALYZE output here..."></textarea>

                    <div class="p-3 rounded-3 bg-light border small text-secondary mb-3">
                        <strong class="text-dark d-block mb-1">Tip for best diagnostics:</strong>
                        <div><strong>PostgreSQL:</strong> <code>EXPLAIN (ANALYZE, BUFFERS, FORMAT JSON) SELECT ...;</code></div>
                        <div><strong>MySQL 8+:</strong> <code>EXPLAIN FORMAT=JSON SELECT ...;</code> or <code>EXPLAIN ANALYZE SELECT ...;</code></div>
                    </div>

                    <button type="button" id="btnAnalyzePlan" class="btn btn-primary w-100 fw-bold">
                        <i class="bi bi-diagram-3 me-2"></i>Visualize Execution Plan
                    </button>
                </div>
            </div>
        </div>

        <!-- Right Visual Tree & Diagnostics -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-speedometer2 text-primary me-2"></i>Execution Tree &amp; Bottlenecks</h6>
                    <span class="badge bg-secondary-subtle text-secondary" id="engineDetectedBadge">Waiting for input</span>
                </div>
                <div class="card-body">
                    <!-- Summary Metrics -->
                    <div class="row g-2 mb-4" id="summaryMetricsRow">
                        <div class="col-6 col-md-3">
                            <div class="p-2 rounded border bg-light text-center">
                                <div class="small text-muted">Execution Time</div>
                                <div class="fw-bold font-monospace text-dark" id="metricExecTime">-</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-2 rounded border bg-light text-center">
                                <div class="small text-muted">Planning / Cost</div>
                                <div class="fw-bold font-monospace text-dark" id="metricPlanCost">-</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-2 rounded border bg-light text-center">
                                <div class="small text-muted">Plan Nodes</div>
                                <div class="fw-bold font-monospace text-dark" id="metricNodeCount">0</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-2 rounded border bg-light text-center">
                                <div class="small text-muted">Warnings Found</div>
                                <div class="fw-bold font-monospace text-danger" id="metricWarnings">0</div>
                            </div>
                        </div>
                    </div>

                    <!-- Findings / Index Recommendations -->
                    <div id="findingsContainer" class="mb-4"></div>

                    <!-- Execution Tree -->
                    <h6 class="fw-bold small text-uppercase text-muted mb-2">Interactive Plan Tree</h6>
                    <div id="planTreeContainer" style="max-height: 540px; overflow-y: auto;"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('DOMContentLoaded', () => {
    const SAMPLES = {
        pg_json: JSON.stringify([{
            "Plan": {
                "Node Type": "Sort",
                "Startup Cost": 18420.12,
                "Total Cost": 19120.55,
                "Plan Rows": 12000,
                "Actual Startup Time": 142.10,
                "Actual Total Time": 198.45,
                "Actual Rows": 48500,
                "Actual Loops": 1,
                "Sort Key": ["created_at DESC"],
                "Sort Method": "external merge",
                "Sort Space Used": 4280,
                "Sort Space Type": "Disk",
                "Shared Hit Blocks": 1240,
                "Shared Read Blocks": 9820,
                "Plans": [
                    {
                        "Node Type": "Seq Scan",
                        "Relation Name": "orders",
                        "Alias": "orders",
                        "Startup Cost": 0.00,
                        "Total Cost": 14500.00,
                        "Plan Rows": 12000,
                        "Actual Startup Time": 0.45,
                        "Actual Total Time": 118.30,
                        "Actual Rows": 48500,
                        "Actual Loops": 1,
                        "Filter": "((status = 'pending'::text) AND (tenant_id = 42))",
                        "Rows Removed by Filter": 215000,
                        "Shared Hit Blocks": 1240,
                        "Shared Read Blocks": 9820
                    }
                ]
            },
            "Planning Time": 1.24,
            "Execution Time": 203.11
        }], null, 2),
        pg_text: `Nested Loop  (cost=0.43..48210.50 rows=120 width=96) (actual time=0.120..312.400 rows=18400 loops=1)
  ->  Seq Scan on users  (cost=0.00..420.00 rows=50 width=32) (actual time=0.020..12.100 rows=4200 loops=1)
        Filter: (plan = 'pro'::text)
        Rows Removed by Filter: 18000
  ->  Index Scan using orders_pkey on orders  (cost=0.43..9.50 rows=2 width=64) (actual time=0.050..0.068 rows=4 loops=4200)
        Index Cond: (user_id = users.id)
Planning Time: 0.85 ms
Execution Time: 318.92 ms`,
        mysql_json: JSON.stringify({
            "query_block": {
                "select_id": 1,
                "cost_info": { "query_cost": "24810.40" },
                "ordering_operation": {
                    "using_temporary_table": true,
                    "using_filesort": true,
                    "nested_loop": [
                        {
                            "table": {
                                "table_name": "invoices",
                                "access_type": "ALL",
                                "rows_examined_per_scan": 142000,
                                "rows_produced_per_join": 8900,
                                "filtered": "6.27",
                                "cost_info": { "read_cost": "21000.00", "eval_cost": "1780.00" },
                                "attached_condition": "((`invoices`.`status` = 'unpaid') and (`invoices`.`due_date` < '2026-11-01'))"
                            }
                        }
                    ]
                }
            }
        }, null, 2),
        mysql_table: `+----+-------------+----------+------+---------------+------+---------+------+--------+----------------------------------------------------+
| id | select_type | table    | type | possible_keys | key  | key_len | ref  | rows   | Extra                                              |
+----+-------------+----------+------+---------------+------+---------+------+--------+----------------------------------------------------+
|  1 | SIMPLE      | sessions | ALL  | NULL          | NULL | NULL    | NULL | 384200 | Using where; Using temporary; Using filesort       |
+----+-------------+----------+------+---------------+------+---------+------+--------+----------------------------------------------------+`
    };

    const explainInput = document.getElementById('explainInput');
    const btnAnalyzePlan = document.getElementById('btnAnalyzePlan');
    const btnClearPlan = document.getElementById('btnClearPlan');
    const engineDetectedBadge = document.getElementById('engineDetectedBadge');
    const metricExecTime = document.getElementById('metricExecTime');
    const metricPlanCost = document.getElementById('metricPlanCost');
    const metricNodeCount = document.getElementById('metricNodeCount');
    const metricWarnings = document.getElementById('metricWarnings');
    const findingsContainer = document.getElementById('findingsContainer');
    const planTreeContainer = document.getElementById('planTreeContainer');

    function escapeHtml(str) {
        return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function extractColumnsFromCondition(condStr) {
        if (!condStr) return [];
        const cols = new Set();
        const matches = condStr.matchAll(/(?:`?([a-zA-Z_][a-zA-Z0-9_]*)`?\.)?`?([a-zA-Z_][a-zA-Z0-9_]*)`?\s*(=|<|>|<=|>=|IS|IN|LIKE)/gi);
        for (const m of matches) {
            const col = m[2];
            if (col && !['NULL', 'TRUE', 'FALSE', 'AND', 'OR', 'text'].includes(col)) {
                cols.add(col);
            }
        }
        return Array.from(cols).slice(0, 3);
    }

    function normalizePgJson(jsonData) {
        const rootObj = Array.isArray(jsonData) ? jsonData[0] : jsonData;
        const plan = rootObj.Plan || rootObj;
        const totalExec = rootObj['Execution Time'] ?? plan['Actual Total Time'] ?? null;
        const planTime = rootObj['Planning Time'] ?? null;

        function walk(node) {
            const loops = node['Actual Loops'] || 1;
            const totalTime = node['Actual Total Time'] != null ? node['Actual Total Time'] * loops : null;
            const children = (node.Plans || []).map(walk);
            const childrenTime = children.reduce((sum, c) => sum + (c.totalTime || 0), 0);
            const selfTime = totalTime != null ? Math.max(0, totalTime - childrenTime) : null;

            return {
                nodeType: node['Node Type'] || 'Node',
                relation: node['Relation Name'] || node['Alias'] || '',
                indexName: node['Index Name'] || '',
                startupCost: node['Startup Cost'],
                totalCost: node['Total Cost'],
                planRows: node['Plan Rows'],
                actualRows: node['Actual Rows'] != null ? node['Actual Rows'] * loops : null,
                loops,
                totalTime,
                selfTime,
                filter: node['Filter'] || node['Index Cond'] || node['Hash Cond'] || '',
                rowsRemoved: node['Rows Removed by Filter'] || 0,
                sortMethod: node['Sort Method'] || '',
                sortSpaceType: node['Sort Space Type'] || '',
                sortSpaceUsed: node['Sort Space Used'] || 0,
                sortKey: Array.isArray(node['Sort Key']) ? node['Sort Key'].join(', ') : '',
                hitBlocks: node['Shared Hit Blocks'] || 0,
                readBlocks: node['Shared Read Blocks'] || 0,
                children
            };
        }

        return {
            engine: 'PostgreSQL (JSON)',
            execTimeMs: totalExec,
            planMetric: planTime != null ? `${planTime.toFixed(2)} ms` : `Cost ${plan['Total Cost'] ?? '-'}`,
            root: walk(plan)
        };
    }

    function parsePgText(text) {
        const lines = text.split(/\r?\n/).filter(l => l.trim());
        let execTimeMs = null;
        let planMetric = '-';
        const nodeStack = [];
        let root = null;

        for (const line of lines) {
            const execM = line.match(/Execution Time:\s*([\d.]+)\s*ms/i);
            if (execM) { execTimeMs = parseFloat(execM[1]); continue; }
            const planM = line.match(/Planning Time:\s*([\d.]+)\s*ms/i);
            if (planM) { planMetric = `${parseFloat(planM[1]).toFixed(2)} ms`; continue; }

            const isArrow = line.includes('->');
            if (isArrow || (!root && /\((cost=|actual time=)/.test(line))) {
                const indent = isArrow ? line.indexOf('->') : 0;
                const clean = isArrow ? line.replace(/^.*->\s*/, '') : line.trim();
                const typeMatch = clean.match(/^([A-Za-z0-9 _:-]+?)(?:\s+using\s+([a-zA-Z0-9_]+))?(?:\s+on\s+([a-zA-Z0-9_.]+))?\s+\(/);
                const costMatch = clean.match(/cost=(?:([\d.]+)\.\.)?([\d.]+)\s+rows=([\d.]+)/);
                const actualMatch = clean.match(/actual time=([\d.]+)\.\.([\d.]+)\s+rows=([\d.]+)\s+loops=(\d+)/);
                const loops = actualMatch ? parseInt(actualMatch[4], 10) : 1;
                const totalTime = actualMatch ? parseFloat(actualMatch[2]) * loops : null;

                const node = {
                    nodeType: typeMatch ? typeMatch[1].trim() : clean.split('(')[0].trim(),
                    indexName: typeMatch && typeMatch[2] ? typeMatch[2] : '',
                    relation: typeMatch && typeMatch[3] ? typeMatch[3] : '',
                    startupCost: costMatch && costMatch[1] ? parseFloat(costMatch[1]) : 0,
                    totalCost: costMatch ? parseFloat(costMatch[2]) : null,
                    planRows: costMatch ? Math.round(parseFloat(costMatch[3])) : null,
                    actualRows: actualMatch ? Math.round(parseFloat(actualMatch[3])) * loops : null,
                    loops,
                    totalTime,
                    selfTime: totalTime,
                    filter: '',
                    rowsRemoved: 0,
                    sortMethod: '',
                    sortSpaceType: '',
                    sortSpaceUsed: 0,
                    sortKey: '',
                    hitBlocks: 0,
                    readBlocks: 0,
                    children: []
                };

                while (nodeStack.length && nodeStack[nodeStack.length - 1].indent >= indent) {
                    nodeStack.pop();
                }
                if (nodeStack.length) {
                    nodeStack[nodeStack.length - 1].node.children.push(node);
                } else {
                    root = node;
                }
                nodeStack.push({ indent, node });
            } else if (nodeStack.length) {
                const current = nodeStack[nodeStack.length - 1].node;
                const filterM = line.match(/(?:Filter|Index Cond|Hash Cond):\s*(.+)/);
                if (filterM) current.filter = filterM[1].trim();
                const removedM = line.match(/Rows Removed by Filter:\s*(\d+)/);
                if (removedM) current.rowsRemoved = parseInt(removedM[1], 10);
                const sortM = line.match(/Sort Method:\s*([^:]+):\s*(Disk|Memory)\s+(\d+)/i);
                if (sortM) {
                    current.sortMethod = sortM[1].trim();
                    current.sortSpaceType = sortM[2].trim();
                    current.sortSpaceUsed = parseInt(sortM[3], 10);
                }
            }
        }

        if (!root) return null;
        function computeSelf(n) {
            n.children.forEach(computeSelf);
            if (n.totalTime != null) {
                const cSum = n.children.reduce((a, b) => a + (b.totalTime || 0), 0);
                n.selfTime = Math.max(0, n.totalTime - cSum);
            }
        }
        computeSelf(root);
        if (execTimeMs == null && root.totalTime != null) execTimeMs = root.totalTime;

        const isMysqlTree = /Table scan on/i.test(text);
        return { engine: isMysqlTree ? 'MySQL 8+ (EXPLAIN ANALYZE)' : 'PostgreSQL (Text)', execTimeMs, planMetric, root };
    }

    function normalizeMysqlJson(data) {
        const qb = data.query_block;
        const rootCost = parseFloat(qb.cost_info?.query_cost || 0) || null;

        function buildFromObj(obj, label = 'Query Block') {
            if (!obj || typeof obj !== 'object') return null;
            if (obj.table) {
                const t = obj.table;
                return {
                    nodeType: `Table Scan (${t.access_type || 'ALL'})`,
                    relation: t.table_name || '',
                    indexName: t.key || '',
                    startupCost: 0,
                    totalCost: parseFloat(t.cost_info?.read_cost || 0) + parseFloat(t.cost_info?.eval_cost || 0),
                    planRows: t.rows_examined_per_scan || null,
                    actualRows: null,
                    loops: 1,
                    totalTime: null,
                    selfTime: null,
                    filter: t.attached_condition || '',
                    rowsRemoved: 0,
                    sortMethod: '',
                    sortSpaceType: '',
                    sortSpaceUsed: 0,
                    sortKey: '',
                    hitBlocks: 0,
                    readBlocks: 0,
                    accessType: t.access_type,
                    children: []
                };
            }
            const children = [];
            if (Array.isArray(obj.nested_loop)) {
                for (const item of obj.nested_loop) {
                    const child = buildFromObj(item, 'Nested Loop Branch');
                    if (child) children.push(child);
                }
            }
            if (obj.ordering_operation) children.push(buildFromObj(obj.ordering_operation, 'Ordering Operation'));
            if (obj.grouping_operation) children.push(buildFromObj(obj.grouping_operation, 'Grouping Operation'));

            const isSort = Boolean(obj.using_filesort);
            const isTemp = Boolean(obj.using_temporary_table);
            return {
                nodeType: isSort || isTemp ? `${label} (${[isTemp ? 'Temp Table' : '', isSort ? 'Filesort' : ''].filter(Boolean).join(' + ')})` : label,
                relation: '',
                indexName: '',
                startupCost: 0,
                totalCost: rootCost,
                planRows: null,
                actualRows: null,
                loops: 1,
                totalTime: null,
                selfTime: null,
                filter: '',
                rowsRemoved: 0,
                sortMethod: isSort ? 'filesort' : '',
                sortSpaceType: isTemp ? 'Temporary Table' : '',
                sortSpaceUsed: 0,
                sortKey: '',
                hitBlocks: 0,
                readBlocks: 0,
                usingFilesort: isSort,
                usingTemp: isTemp,
                children: children.filter(Boolean)
            };
        }

        const root = buildFromObj(qb, 'MySQL Query Block');
        return { engine: 'MySQL (JSON)', execTimeMs: null, planMetric: rootCost ? `Cost ${rootCost}` : '-', root };
    }

    function parseMysqlTable(text) {
        const lines = text.split(/\r?\n/).filter(l => l.includes('|') && !l.startsWith('+-'));
        if (lines.length < 2) return null;
        const headers = lines[0].split('|').map(s => s.trim().toLowerCase()).filter(Boolean);
        const rows = lines.slice(1).map(line => line.split('|').map(s => s.trim()).filter((_, idx, arr) => idx > 0 && idx < arr.length - 1));
        if (!headers.includes('table') || !rows.length) return null;

        const children = rows.map(cols => {
            const rowObj = {};
            headers.forEach((h, i) => { rowObj[h] = cols[i] ?? ''; });
            const extra = rowObj.extra || '';
            return {
                nodeType: `MySQL ${rowObj.select_type || 'SIMPLE'} (${rowObj.type || 'ALL'})`,
                relation: rowObj.table || '',
                indexName: rowObj.key && rowObj.key !== 'NULL' ? rowObj.key : '',
                startupCost: 0,
                totalCost: null,
                planRows: parseInt(rowObj.rows, 10) || null,
                actualRows: null,
                loops: 1,
                totalTime: null,
                selfTime: null,
                filter: extra,
                rowsRemoved: 0,
                sortMethod: /filesort/i.test(extra) ? 'filesort' : '',
                sortSpaceType: /temporary/i.test(extra) ? 'Temporary Table' : '',
                sortSpaceUsed: 0,
                sortKey: '',
                hitBlocks: 0,
                readBlocks: 0,
                accessType: rowObj.type,
                usingFilesort: /filesort/i.test(extra),
                usingTemp: /temporary/i.test(extra),
                children: []
            };
        });

        const root = children.length === 1 ? children[0] : {
            nodeType: 'MySQL Multi-Table Execution',
            relation: '', indexName: '', startupCost: 0, totalCost: null, planRows: null, actualRows: null, loops: 1,
            totalTime: null, selfTime: null, filter: '', rowsRemoved: 0, sortMethod: '', sortSpaceType: '', sortSpaceUsed: 0, sortKey: '', hitBlocks: 0, readBlocks: 0,
            children
        };
        return { engine: 'MySQL (Tabular)', execTimeMs: null, planMetric: 'Estimated Rows Only', root };
    }

    function parseAnyExplain(raw) {
        const trimmed = raw.trim();
        if (!trimmed) return null;
        if (trimmed.startsWith('{') || trimmed.startsWith('[')) {
            const parsed = JSON.parse(trimmed);
            if ((Array.isArray(parsed) && parsed[0]?.Plan) || parsed?.Plan) {
                return normalizePgJson(parsed);
            }
            if (parsed?.query_block) {
                return normalizeMysqlJson(parsed);
            }
        }
        if (trimmed.includes('|') && /select_type/i.test(trimmed)) {
            const tbl = parseMysqlTable(trimmed);
            if (tbl) return tbl;
        }
        return parsePgText(trimmed);
    }

    function analyzeTree(parsed) {
        const findings = [];
        let nodeCount = 0;
        const totalExec = parsed.execTimeMs || parsed.root.totalTime || 0;

        function inspect(node) {
            nodeCount++;
            const isSeqScan = /Seq Scan|Table scan/i.test(node.nodeType) || node.accessType === 'ALL';
            const rowsScanned = (node.actualRows ?? node.planRows ?? 0) + (node.rowsRemoved || 0);

            if (isSeqScan && rowsScanned >= 1000) {
                const cols = extractColumnsFromCondition(node.filter);
                const idxSql = node.relation && cols.length
                    ? `CREATE INDEX idx_${node.relation}_${cols.join('_')} ON ${node.relation} (${cols.join(', ')});`
                    : (node.relation ? `-- Add an index on the WHERE/JOIN filter column(s) of "${node.relation}"` : '');
                findings.push({
                    severity: 'danger',
                    title: `Full Table / Sequential Scan on "${node.relation || 'table'}"`,
                    detail: `Scanned ~${rowsScanned.toLocaleString()} rows${node.rowsRemoved ? ` and discarded ${node.rowsRemoved.toLocaleString()} via filter` : ''}.`,
                    fix: idxSql
                });
            }

            if (node.sortSpaceType === 'Disk') {
                findings.push({
                    severity: 'warning',
                    title: `Disk Sort Spill (${node.sortSpaceUsed} KB external merge)`,
                    detail: `Sorting spilled to disk because work_mem was exceeded for ${node.sortKey || 'ORDER BY'}.`,
                    fix: node.sortKey ? `Add an index matching (${node.sortKey}) or increase session work_mem.` : `Increase work_mem or add a pre-sorted index.`
                });
            }

            if (node.usingFilesort || node.usingTemp) {
                findings.push({
                    severity: 'warning',
                    title: `MySQL ${[node.usingTemp ? 'Using temporary' : '', node.usingFilesort ? 'Using filesort' : ''].filter(Boolean).join(' & ')}`,
                    detail: `MySQL could not satisfy WHERE + ORDER BY/GROUP BY via a single index.`,
                    fix: `Create a composite index following Equality columns first, then Sort/Range columns.`
                });
            }

            if (node.planRows && node.actualRows != null) {
                const ratio = Math.max(node.actualRows / Math.max(1, node.planRows), node.planRows / Math.max(1, node.actualRows));
                if (ratio >= 10) {
                    findings.push({
                        severity: 'warning',
                        title: `Severe Row Estimate Skew (${ratio.toFixed(1)}x off) on ${node.nodeType}`,
                        detail: `Planner estimated ${node.planRows.toLocaleString()} rows, actual was ${node.actualRows.toLocaleString()}. Stale table statistics can trigger bad join choices.`,
                        fix: node.relation ? `ANALYZE ${node.relation};` : `Run ANALYZE on affected tables.`
                    });
                }
            }

            if (node.loops >= 500) {
                findings.push({
                    severity: 'warning',
                    title: `High Loop Count (${node.loops.toLocaleString()} loops) in ${node.nodeType}`,
                    detail: `Inner node ran ${node.loops.toLocaleString()} times—often caused by an underestimated Nested Loop.`,
                    fix: `Ensure join key has an index, or run ANALYZE so the planner considers Hash Join.`
                });
            }

            node.children.forEach(inspect);
        }

        inspect(parsed.root);

        function renderNodeHtml(node, depth = 0) {
            const pct = totalExec > 0 && node.totalTime != null ? Math.min(100, (node.totalTime / totalExec) * 100) : null;
            const sevClass = (pct !== null && pct >= 45) || /Seq Scan|Table scan/i.test(node.nodeType) || node.accessType === 'ALL'
                ? 'severity-hot'
                : ((pct !== null && pct >= 15) || node.sortSpaceType === 'Disk' || node.usingFilesort ? 'severity-warm' : 'severity-ok');

            const totalBlocks = (node.hitBlocks || 0) + (node.readBlocks || 0);
            const cacheHitPct = totalBlocks > 0 ? Math.round((node.hitBlocks / totalBlocks) * 100) : null;
            const childrenHtml = node.children.map(c => renderNodeHtml(c, depth + 1)).join('');

            return `
                <div class="${depth > 0 ? 'plan-node mt-2' : ''}">
                    <div class="card plan-card ${sevClass} mb-2 shadow-none border">
                        <div class="card-body py-2 px-3 small">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-1">
                                <div>
                                    <strong class="text-dark">${escapeHtml(node.nodeType)}</strong>
                                    ${node.relation ? `<span class="badge bg-primary-subtle text-primary ms-1">${escapeHtml(node.relation)}</span>` : ''}
                                    ${node.indexName ? `<span class="badge bg-success-subtle text-success ms-1"><i class="bi bi-lightning-fill"></i> ${escapeHtml(node.indexName)}</span>` : ''}
                                </div>
                                <div class="font-monospace">
                                    ${node.totalTime != null ? `<span class="badge bg-dark">${node.totalTime.toFixed(2)} ms (${pct ? pct.toFixed(1) : '0'}%)</span>` : ''}
                                    ${node.selfTime != null && node.children.length ? `<span class="badge bg-secondary ms-1">self ${node.selfTime.toFixed(2)} ms</span>` : ''}
                                    ${node.totalCost != null ? `<span class="badge bg-light text-dark border ms-1">cost ${node.totalCost}</span>` : ''}
                                </div>
                            </div>
                            ${pct !== null ? `<div class="progress mb-2" style="height:5px;"><div class="progress-bar ${pct >= 45 ? 'bg-danger' : pct >= 15 ? 'bg-warning' : 'bg-success'}" style="width:${pct.toFixed(1)}%"></div></div>` : ''}
                            <div class="d-flex flex-wrap gap-3 text-secondary font-monospace" style="font-size: 0.78rem;">
                                ${node.planRows != null ? `<span>Est Rows: <strong>${node.planRows.toLocaleString()}</strong></span>` : ''}
                                ${node.actualRows != null ? `<span>Actual Rows: <strong>${node.actualRows.toLocaleString()}</strong></span>` : ''}
                                ${node.loops > 1 ? `<span>Loops: <strong>${node.loops.toLocaleString()}</strong></span>` : ''}
                                ${totalBlocks > 0 ? `<span>Buffers Hit/Read: <strong>${node.hitBlocks}/${node.readBlocks}</strong> (${cacheHitPct}% cache)</span>` : ''}
                            </div>
                            ${node.filter ? `<div class="mt-1 font-monospace text-muted" style="font-size:0.78rem;"><strong>Condition:</strong> ${escapeHtml(node.filter)}</div>` : ''}
                        </div>
                    </div>
                    ${childrenHtml}
                </div>
            `;
        }

        return { findings, nodeCount, treeHtml: renderNodeHtml(parsed.root) };
    }

    function runAnalysis() {
        const raw = explainInput.value;
        if (!raw.trim()) {
            findingsContainer.innerHTML = '';
            planTreeContainer.innerHTML = '<div class="text-center text-muted py-5 small">Paste an EXPLAIN / EXPLAIN ANALYZE output on the left or choose a sample plan.</div>';
            engineDetectedBadge.textContent = 'Waiting for input';
            metricExecTime.textContent = '-';
            metricPlanCost.textContent = '-';
            metricNodeCount.textContent = '0';
            metricWarnings.textContent = '0';
            return;
        }

        try {
            const parsed = parseAnyExplain(raw);
            if (!parsed || !parsed.root) {
                throw new Error('Could not detect a valid PostgreSQL or MySQL EXPLAIN output.');
            }
            const res = analyzeTree(parsed);

            engineDetectedBadge.textContent = parsed.engine;
            engineDetectedBadge.className = 'badge bg-primary';
            metricExecTime.textContent = parsed.execTimeMs != null ? `${parsed.execTimeMs.toFixed(2)} ms` : 'N/A (No ANALYZE)';
            metricPlanCost.textContent = parsed.planMetric;
            metricNodeCount.textContent = res.nodeCount;
            metricWarnings.textContent = res.findings.length;

            if (res.findings.length) {
                findingsContainer.innerHTML = res.findings.map((f, idx) => `
                    <div class="alert alert-${f.severity} py-2 px-3 small mb-2">
                        <div class="fw-bold">${escapeHtml(f.title)}</div>
                        <div class="mb-1">${escapeHtml(f.detail)}</div>
                        ${f.fix ? `<div class="bg-dark text-light p-2 rounded font-monospace mt-1 d-flex justify-content-between align-items-center gap-2"><span>${escapeHtml(f.fix)}</span><button type="button" class="btn btn-outline-light btn-sm py-0 px-2 copy-sql-fix" data-fix-idx="${idx}" title="Copy SQL Fix"><i class="bi bi-clipboard"></i></button></div>` : ''}
                    </div>
                `).join('');
                findingsContainer.querySelectorAll('.copy-sql-fix').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const fixText = res.findings[parseInt(btn.dataset.fixIdx, 10)]?.fix;
                        if (fixText) copyToClipboard(fixText, btn, 'SQL fix copied!');
                    });
                });
            } else {
                findingsContainer.innerHTML = '<div class="alert alert-success py-2 px-3 small mb-3"><i class="bi bi-check-circle-fill me-1"></i>No major sequential scans, disk spills, or severe row misestimates detected!</div>';
            }

            planTreeContainer.innerHTML = res.treeHtml;
        } catch (err) {
            engineDetectedBadge.textContent = 'Parse Error';
            engineDetectedBadge.className = 'badge bg-danger';
            findingsContainer.innerHTML = `<div class="alert alert-danger small">${escapeHtml(err.message)}</div>`;
            planTreeContainer.innerHTML = '';
        }
    }

    btnAnalyzePlan.addEventListener('click', runAnalysis);
    btnClearPlan.addEventListener('click', () => {
        explainInput.value = '';
        runAnalysis();
    });

    document.querySelectorAll('.sample-plan').forEach(el => {
        el.addEventListener('click', (e) => {
            e.preventDefault();
            explainInput.value = SAMPLES[el.dataset.plan] || '';
            runAnalysis();
        });
    });

    // Load default Postgres JSON sample on init
    explainInput.value = SAMPLES.pg_json;
    runAnalysis();
});
</script>
@endpush
