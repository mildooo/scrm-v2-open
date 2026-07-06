<template>
  <div class="page-container">
    <!-- 升级提示横幅 -->
    <div class="upgrade-banner">
      <div class="upgrade-text">
        <h3>🎉 你正在使用 SCRM V2 开源版</h3>
        <p>完整版包含 SOP 自动化、AI 接待、群运营、企微对接等 30+ 模块</p>
      </div>
      <el-button type="warning" round @click="goUpgrade">立即升级</el-button>
    </div>

    <!-- 4 个核心指标 -->
    <el-row :gutter="16" class="metrics">
      <el-col :span="6">
        <el-card>
          <div class="metric-item">
            <div class="metric-icon" style="background: #409EFF">
              <el-icon><User /></el-icon>
            </div>
            <div>
              <div class="metric-value">{{ overview.customer_total || 0 }}</div>
              <div class="metric-label">客户总数</div>
            </div>
          </div>
        </el-card>
      </el-col>
      <el-col :span="6">
        <el-card>
          <div class="metric-item">
            <div class="metric-icon" style="background: #67C23A">
              <el-icon><Plus /></el-icon>
            </div>
            <div>
              <div class="metric-value">{{ overview.customer_today || 0 }}</div>
              <div class="metric-label">今日新增</div>
            </div>
          </div>
        </el-card>
      </el-col>
      <el-col :span="6">
        <el-card>
          <div class="metric-item">
            <div class="metric-icon" style="background: #E6A23C">
              <el-icon><PriceTag /></el-icon>
            </div>
            <div>
              <div class="metric-value">{{ overview.channel_total || 0 }}</div>
              <div class="metric-label">活跃活码</div>
            </div>
          </div>
        </el-card>
      </el-col>
      <el-col :span="6">
        <el-card>
          <div class="metric-item">
            <div class="metric-icon" style="background: #F56C6C">
              <el-icon><CollectionTag /></el-icon>
            </div>
            <div>
              <div class="metric-value">{{ overview.tag_total || 0 }}</div>
              <div class="metric-label">标签数</div>
            </div>
          </div>
        </el-card>
      </el-col>
    </el-row>

    <!-- 7日趋势 + 来源分布 -->
    <el-row :gutter="16" style="margin-top: 16px">
      <el-col :span="14">
        <el-card>
          <template #header>7 日新增趋势</template>
          <div ref="trendChartRef" class="chart"></div>
        </el-card>
      </el-col>
      <el-col :span="10">
        <el-card>
          <template #header>客户来源 TOP 10</template>
          <div ref="sourceChartRef" class="chart"></div>
        </el-card>
      </el-col>
    </el-row>

    <!-- 活码排行 + 标签分布 -->
    <el-row :gutter="16" style="margin-top: 16px">
      <el-col :span="12">
        <el-card>
          <template #header>活码排行（带客数）</template>
          <el-table :data="overview.channel_ranking || []" size="small">
            <el-table-column prop="name" label="名称" />
            <el-table-column prop="scan_count" label="扫码数" width="80" align="right" />
            <el-table-column prop="customer_count" label="客户数" width="80" align="right" />
          </el-table>
        </el-card>
      </el-col>
      <el-col :span="12">
        <el-card>
          <template #header>标签分布</template>
          <div ref="tagChartRef" class="chart"></div>
        </el-card>
      </el-col>
    </el-row>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, nextTick } from 'vue'
import * as echarts from 'echarts'
import { getOverview, type DashboardOverview } from '@/api/dashboard'

const overview = ref<Partial<DashboardOverview>>({})
const trendChartRef = ref<HTMLDivElement>()
const sourceChartRef = ref<HTMLDivElement>()
const tagChartRef = ref<HTMLDivElement>()

let trendChart: echarts.ECharts | null
let sourceChart: echarts.ECharts | null
let tagChart: echarts.ECharts | null

function goUpgrade() {
  window.open('https://scrm.3mw.com.cn', '_blank')
}

async function loadData() {
  const res = await getOverview()
  overview.value = res.data
  await nextTick()
  renderCharts()
}

function renderCharts() {
  // 趋势图
  if (trendChartRef.value) {
    trendChart?.dispose()
    trendChart = echarts.init(trendChartRef.value)
    trendChart.setOption({
      tooltip: { trigger: 'axis' },
      grid: { left: 40, right: 20, top: 20, bottom: 30 },
      xAxis: {
        type: 'category',
        data: overview.value.trend_7days?.map((t) => t.date.slice(5)) || [],
      },
      yAxis: { type: 'value' },
      series: [
        {
          type: 'line',
          smooth: true,
          areaStyle: { opacity: 0.3 },
          data: overview.value.trend_7days?.map((t) => t.count) || [],
        },
      ],
    })
  }

  // 来源饼图
  if (sourceChartRef.value) {
    sourceChart?.dispose()
    sourceChart = echarts.init(sourceChartRef.value)
    sourceChart.setOption({
      tooltip: { trigger: 'item' },
      series: [
        {
          type: 'pie',
          radius: ['40%', '70%'],
          data: overview.value.source_distribution?.map((s) => ({
            value: s.count,
            name: s.source || '未知',
          })) || [],
        },
      ],
    })
  }

  // 标签分布
  if (tagChartRef.value) {
    tagChart?.dispose()
    tagChart = echarts.init(tagChartRef.value)
    tagChart.setOption({
      tooltip: { trigger: 'axis' },
      grid: { left: 80, right: 20, top: 20, bottom: 30 },
      xAxis: { type: 'value' },
      yAxis: {
        type: 'category',
        data: overview.value.tag_distribution?.map((t) => t.name).reverse() || [],
      },
      series: [
        {
          type: 'bar',
          data: overview.value.tag_distribution?.map((t) => t.count).reverse() || [],
          itemStyle: { color: '#409EFF' },
        },
      ],
    })
  }
}

onMounted(() => {
  loadData()
  window.addEventListener('resize', renderCharts)
})
</script>

<style scoped>
.metrics { margin-bottom: 0; }
.metric-item { display: flex; align-items: center; gap: 16px; }
.metric-icon {
  width: 48px;
  height: 48px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 24px;
}
.metric-value { font-size: 24px; font-weight: 600; color: #303133; }
.metric-label { font-size: 13px; color: #909399; }
.chart { height: 300px; }
</style>
