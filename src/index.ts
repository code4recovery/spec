import { languages } from "./languages";
import { types } from "./types";

export type Language = (typeof languages)[number];
export type MeetingType = keyof typeof types;

export function isMeetingType(type: string): type is MeetingType {
  return Object.prototype.hasOwnProperty.call(types, type);
}

export function isSupportedLanguage(language: string): language is Language {
  return languages.includes(language as Language);
}

export function getTypesForLanguage(
  language: Language
): Record<MeetingType, string>;
export function getTypesForLanguage(
  language: string
): Partial<Record<MeetingType, string>>;
export function getTypesForLanguage(language: string) {
  const typesForLanguage: Partial<Record<MeetingType, string>> = {};
  for (const type in types) {
    if (isMeetingType(type) && isSupportedLanguage(language)) {
      typesForLanguage[type] = types[type][language];
    }
  }
  return typesForLanguage;
}
