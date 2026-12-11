"""Named sample presets. Values are examples for the write-up."""

PRESETS = {
    'Money Notes': 'Preset Money Notes on the GTA 5 Online page.',
    'Business Planner': 'Business Planner for GTA 5 Online.',
    'Vehicle List': 'GTA 5 Online entry called Vehicle List.',
}


def names():
    return list(PRESETS)


def get(name):
    return PRESETS[name]
# 5xa5-570e
