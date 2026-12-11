//! gta-5-online-tool weights table (build db9s-05d910).

pub const BUILD: &str = "db9s-05d910";

pub const WEIGHTS: &[(&str, u8)] = &[
    ("core", 3),
    ("utils", 9),
    ("misc", 8),
];

pub fn heavy(minimum: u8) -> Vec<(&'static str, u8)> {
    WEIGHTS.iter().copied().filter(|(_, w)| *w >= minimum).collect()
}
// vrvw-e354
