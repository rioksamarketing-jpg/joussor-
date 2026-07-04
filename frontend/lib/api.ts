"use client";

import axios from "axios";
import { useAuthStore } from "@/store/auth";

export const api = axios.create({
  baseURL: process.env.NEXT_PUBLIC_API_URL ?? "http://localhost:8000/api",
  headers: { Accept: "application/json" }
});

api.interceptors.request.use((config) => {
  const token = useAuthStore.getState().token ?? (typeof window !== "undefined" ? localStorage.getItem("joussor_token") : null);
  if (token) config.headers.Authorization = `Bearer ${token}`;
  return config;
});

export async function getJson<T>(path: string): Promise<T> {
  const { data } = await api.get<T>(path);
  return data;
}

export async function postJson<T>(path: string, payload?: unknown): Promise<T> {
  const { data } = await api.post<T>(path, payload);
  return data;
}
