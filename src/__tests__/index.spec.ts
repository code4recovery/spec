import {
  isMeetingType,
  isSupportedLanguage,
  getTypesForLanguage,
  MeetingType,
} from "../index";
import { languages } from "../languages";
import { types } from "../types";

describe("spec", () => {
  it("should return true for supported meeting types", () => {
    expect(isMeetingType("T")).toBe(true);
  });

  it("should return false for unsupported meeting types", () => {
    expect(isMeetingType("FOO")).toBe(false);
  });

  it("should not treat inherited object properties as meeting types", () => {
    expect(isMeetingType("toString")).toBe(false);
    expect(isMeetingType("constructor")).toBe(false);
  });

  it("should return true for supported language", () => {
    expect(isSupportedLanguage("en")).toBe(true);
    expect(isSupportedLanguage("de")).toBe(true);
    expect(isSupportedLanguage("lv")).toBe(true);
  });

  it("should return false for unsupported language", () => {
    expect(isSupportedLanguage("FOO")).toBe(false);
  });

  it("should return a translation of every type for each language", () => {
    for (const language of languages) {
      const translated = getTypesForLanguage(language);
      for (const type of Object.keys(types) as MeetingType[]) {
        expect(translated[type]).toBeTruthy();
      }
    }
    expect(getTypesForLanguage("en").O).toBe("Open");
  });

  it("should return no types for an unsupported language", () => {
    expect(getTypesForLanguage("FOO")).toEqual({});
  });
});
