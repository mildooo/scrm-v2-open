import request from './request'

export interface DashboardOverview {
  customer_total: number
  customer_today: number
  channel_total: number
  tag_total: number
  source_distribution: { source: string; count: number }[]
  tag_distribution: { tag_id: number; name: string; color: string; count: number }[]
  channel_ranking: { id: number; name: string; code: string; scan_count: number; customer_count: number }[]
  trend_7days: { date: string; count: number }[]
}

export const getOverview = () => request.get<DashboardOverview>('/dashboard/overview')
