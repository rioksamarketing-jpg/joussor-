"use client";

import { create } from "zustand";
import type { User } from "@/types/api";

type AuthState = {
  token: string | null;
  user: User | null;
  setSession: (token: string, user: User) => void;
  clearSession: () => void;
  hydrate: () => void;
};

export const useAuthStore = create<AuthState>((set) => ({
  token: null,
  user: null,
  setSession: (token, user) => {
    localStorage.setItem("joussor_token", token);
    localStorage.setItem("joussor_user", JSON.stringify(user));
    set({ token, user });
  },
  clearSession: () => {
    localStorage.removeItem("joussor_token");
    localStorage.removeItem("joussor_user");
    set({ token: null, user: null });
  },
  hydrate: () => {
    const token = localStorage.getItem("joussor_token");
    const rawUser = localStorage.getItem("joussor_user");
    set({ token, user: rawUser ? JSON.parse(rawUser) : null });
  }
}));
